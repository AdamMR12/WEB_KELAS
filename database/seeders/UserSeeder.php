<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Aakip Hasan Mutakin', 'email' => 'aakip@memorywall.test', 'level' => User::LEVEL_ADMIN, 'role' => 'member'],
            ['name' => 'Admin Utama',         'email' => 'admin@memorywall.test', 'level' => User::LEVEL_ADMIN, 'role' => 'member'],
            ['name' => 'User Biasa',          'email' => 'user@memorywall.test',  'level' => User::LEVEL_USER,  'role' => 'member'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                array_merge($u, [
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active'         => true,
                ])
            );
        }
    }
}
