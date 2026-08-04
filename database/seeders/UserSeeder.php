<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name'      => 'Administrator',
                'email'     => 'admin@kasirku.test',
                'password'  => Hash::make('admin123'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        // Kasir default
        User::firstOrCreate(
            ['username' => 'kasir1'],
            [
                'name'      => 'Kasir Satu',
                'email'     => 'kasir1@kasirku.test',
                'password'  => Hash::make('kasir123'),
                'role'      => 'kasir',
                'is_active' => true,
            ]
        );
    }
}
