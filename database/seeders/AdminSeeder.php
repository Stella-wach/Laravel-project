<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        User::create([
            'role_id' => $adminRole->id,
            'name' => 'Hotel Administrator',
            'email' => 'admin@gmail.com',
            'phone' => '0712345678',
            'password' => Hash::make('admin@123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create a demo guest user (optional)
        $guestRole = Role::where('name', 'guest')->first();

        User::create([
            'role_id' => $guestRole->id,
            'name' => 'John Doe',
            'email' => 'guest@gmail.com',
            'phone' => '0723456789',
            'password' => Hash::make('guest@123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
