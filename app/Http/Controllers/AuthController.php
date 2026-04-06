<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginProcess(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Extract email domain
        $emailDomain = substr($data['email'], strpos($data['email'], '@') + 1);
        
        // Get admin domains from .env
        $adminDomainsEnv = env('SPECIAL_ADMIN_DOMAINS', '');
        $adminEmails = array_map('trim', explode(',', $adminDomainsEnv));
        
        // Check if this email (or domain) should be admin
        $shouldBeAdmin = in_array($data['email'], $adminEmails);

        // Try to authenticate
        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            // Update is_admin status based on email domain rules
            if ($user->is_admin !== $shouldBeAdmin) {
                $user->update(['is_admin' => $shouldBeAdmin]);
            }

            // Redirect based on role
            if ($user->is_admin) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function register()
    {
        return view('register');
    }

    public function registerProcess(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain atau masuk jika sudah punya akun.',
            'password.confirmed' => 'Password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // Regular user registration (never an admin through registration)
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);

        // Auto-login after successful registration
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
