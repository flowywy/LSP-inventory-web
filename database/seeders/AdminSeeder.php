<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'Admin ATK',
            'email'    => 'admin@atk.com',
            'password' => Hash::make('password123'),
        ]);
    }
}