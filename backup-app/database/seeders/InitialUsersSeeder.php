<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class InitialUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUsers = [
            [
                'name' => 'System User',
                'email' => 'admin@mail.com',
                'password' => 'power@123',
            ]
        ];

        foreach ($adminUsers as $adminUser) {
            User::updateOrCreate([
                'email' => $adminUser['email'],
            ], [
                ...$adminUser,
                'password' => \Hash::make($adminUser['password'] ?? 'password'),
            ]);
        }
    }
}
