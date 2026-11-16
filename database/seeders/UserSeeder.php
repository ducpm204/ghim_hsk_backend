<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::withTrashed()->updateOrCreate(
            ['user_name' => 'user'],
            [
                'first_name' => 'User1',
                'last_name' => 'User1',
                'email' => 'user1@example.com',
                'password_hash' => Hash::make('password'),
                'host' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
