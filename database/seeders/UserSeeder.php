<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus user lama biar tidak duplikat
        DB::table('users')->where('email', 'admin@test.com')->delete();

        // Buat Akun Admin
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'), // Password Admin
            'role' => 'admin', // Role Admin
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}