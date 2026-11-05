<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create or update the local administrator account.
     */
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (! is_string($password) || strlen($password) < 8) {
            throw new RuntimeException(
                'ADMIN_PASSWORD must be set and contain at least 8 characters before running the seeder.'
            );
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@admin.com')],
            [
                'name' => 'Administrador do Sistema',
                'password' => Hash::make($password),
                'role' => 'admin',
                'active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
