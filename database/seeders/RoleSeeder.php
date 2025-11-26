<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'description' => 'Hotel Administrator with full access'
            ],
            [
                'name' => 'guest',
                'description' => 'Hotel Guest with booking access'
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
