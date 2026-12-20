<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin',    'email' => 'admin@example.com',    'password' => 'admin123',    'role' => 'admin'],
            ['name' => 'Operator', 'email' => 'operator@example.com', 'password' => 'operator123', 'role' => 'operator'],
            ['name' => 'User',     'email' => 'user@example.com',     'password' => 'user123',     'role' => 'user'],
        ];

        foreach ($accounts as $a) {
            User::forceCreate([
                'name' => $a['name'],
                'email' => $a['email'],
                'password' => Hash::make($a['password']),
                'role' => $a['role'],
            ]);
        }
    }
}