<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $username = env('ADMIN_USERNAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$username || !$email || !$password) {
            throw new RuntimeException(
                'Konfigurasi akun Admin belum lengkap di file .env'
            );
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'username' => $username,
                'password' => $password,
                'role' => 'admin',
                'status_akun' => 'aktif',
            ]
        );
    }
}
