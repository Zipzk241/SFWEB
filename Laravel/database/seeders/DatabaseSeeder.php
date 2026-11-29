<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'client'] as $role) {
            User::create(['name' => $role, 'email' => "$role@example.com", 'password' => '1111', 'role' => $role]);
        }
    }
}
