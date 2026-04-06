<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Get admin domains from .env
        $adminDomainsEnv = env('SPECIAL_ADMIN_DOMAINS', '');
        $adminEmails = array_map('trim', explode(',', $adminDomainsEnv));

        // Create admin users
        foreach ($adminEmails as $email) {
            if (!empty($email)) {
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => ucfirst(strstr($email, '@', true)),
                        'password' => Hash::make('password'),
                        'is_admin' => true,
                    ]
                );
            }
        }

        // Create test regular user
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // Seed slots
        $this->call(SlotSeeder::class);
    }
}
