<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed akun admin, bendahara, dan pengurus.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@koperasi.test',
                'password' => 'admin12345',
                'role' => 'admin',
            ],
            [
                'name' => 'Sri Wahyuni',
                'email' => 'bendahara@koperasi.test',
                'password' => 'bendahara123',
                'role' => 'bendahara',
            ],
            [
                'name' => 'Joko Prasetyo',
                'email' => 'pengurus@koperasi.test',
                'password' => 'pengurus123',
                'role' => 'pengurus',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                ]
            );

            $user->forceFill([
                'role' => $data['role'],
                'is_active' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }
    }
}
