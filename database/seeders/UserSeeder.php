<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rey@gmail.com'],
            [
                'name' => 'Admin',
                'username' => 'reysilla',
                'password' => Hash::make('rey1234'),
                'role' => 'admin'
            ]
        );

        User::updateOrCreate(
            ['email' => 'breff@gmail.com'],
            [
                'name' => 'Kasir',
                'username' => 'breff',
                'password' => Hash::make('breffjelek'),
                'role' => 'kasir'
            ]
        );
    }
}