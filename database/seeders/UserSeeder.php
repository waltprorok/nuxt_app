<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Alex Morgan',
                'email' => 'alex@example.com',
            ],
            [
                'name' => 'Sarah Mitchell',
                'email' => 'sarah@example.com',
            ],
            [
                'name' => 'James Wilson',
                'email' => 'james@example.com',
            ],
            [
                'name' => 'Emily Chen',
                'email' => 'emily@example.com',
            ],
            [
                'name' => 'Michael Brooks',
                'email' => 'michael@example.com',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
