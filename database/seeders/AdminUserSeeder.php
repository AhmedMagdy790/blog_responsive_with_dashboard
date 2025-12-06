<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\UserType;
use App\UserStatus;


class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'username' => 'Admin',
                'password' => Hash::make('admin'),
                  'type' => UserType::SuperAdmin,
                'status' => UserStatus::Active
                ]
            );
    }
}
