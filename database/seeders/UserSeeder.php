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
            // ===== Data hasil import dari Excel =====
            ['name' => 'Erni Indrayani', 'username' => 'erni', 'email' => 'contoh@gmail.com', 'password' => 'contoh', 'role' => 'admin', 'cabang' => 'none'],        
        ];

        foreach ($users as $data) {
            User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => strtolower($data['role']),
                'cabang' => $data['cabang'] === 'Tidak Ada (admin)' ? 'none' : strtolower($data['cabang']),
            ]);
        }
    }
}
