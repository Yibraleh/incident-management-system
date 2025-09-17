<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'it@example.com'],
            ['name' => 'IT Member', 'password' => Hash::make('password'), 'role' => 'it_member']
        );

        User::updateOrCreate(
            ['email' => 'employee@example.com'],
            ['name' => 'Employee', 'password' => Hash::make('password'), 'role' => 'employee']
        );
    }
}
