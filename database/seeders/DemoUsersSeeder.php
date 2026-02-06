<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'pm@mail.com'],
            [
                'name' => 'PM User',
                'password' => Hash::make('password123'),
                'role' => 'pm',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dev1@mail.com'],
            [
                'name' => 'Dev One',
                'password' => Hash::make('password123'),
                'role' => 'dev',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dev2@mail.com'],
            [
                'name' => 'Dev Two',
                'password' => Hash::make('password123'),
                'role' => 'dev',
            ]
        );
    }
}
