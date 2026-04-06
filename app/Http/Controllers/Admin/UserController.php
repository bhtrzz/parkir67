<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search filter
        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->q.'%')
                  ->orWhere('email', 'like', '%'.$request->q.'%');
        }

        // Role filter
        if ($request->filled('role') && in_array($request->role, ['admin', 'user'])) {
            if ($request->role === 'admin') {
                $query->where('is_admin', true);
            } else {
                $query->where('is_admin', false);
            }
        }

        $users = $query->withCount('parkirs')
                       ->orderBy('id', 'desc')
                       ->paginate(15)
                       ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show detail user dengan parkir history
     */
    public function show($id)
    {
        $user = User::with(['parkirs' => function($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);

        // don't allow toggling yourself
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Tidak dapat mengubah role akun sendiri.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect()->back()->with('success', 'Status admin diubah.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // prevent deleting yourself
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User dihapus.');
    }

    /**
     * Show edit form for a user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user attributes
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User diperbarui.');
    }
}
