<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        foreach (['admin', 'it', 'user'] as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        // OPTIONAL: create quick test users (change emails/passwords later)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('Password123!')]
        );
        $admin->assignRole('admin');

        $it = User::firstOrCreate(
            ['email' => 'it@example.com'],
            ['name' => 'IT Member', 'password' => Hash::make('Password123!')]
        );
        $it->assignRole('it');
    }
}
