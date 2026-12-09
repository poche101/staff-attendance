<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First login. Change the password straight away.
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'email' => 'admin@attendance.local', 'password' => 'ChangeMe123!', 'role' => 'admin']
        );
    }
}
