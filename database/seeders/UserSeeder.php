<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin OneCare',
                'email' => 'admin@onecare.test',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Teknisi OneCare',
                'email' => 'teknisi@onecare.test',
                'password' => 'password',
                'role' => 'teknisi',
                'is_active' => true,
            ],
            [
                'name' => 'Tenant OneCare',
                'email' => 'tenant@onecare.test',
                'password' => 'password',
                'role' => 'tenant',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::query()->updateOrCreate(
                ['email' => $data['email']],
                $data,
            );
        }
    }
}
