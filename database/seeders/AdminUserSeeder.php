<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin GameStore',
            'email' => 'banistore@gamestore.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // User biasa untuk testing
        DB::table('users')->insert([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}