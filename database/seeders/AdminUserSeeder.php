<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@plmun.edu.ph'],
            [
                'name' => 'PLMun Administrator',
                'password' => Hash::make('AdminPortal123!'),
                'role' => 'admin',
            ]
        );
    }
}