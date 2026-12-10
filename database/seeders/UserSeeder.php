<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrador',
                'email' => 'admin@restaurant.com',
                'password' => 'password123',
                'role' => 'admin',
                'active' => true,
            ],
            [
                'name' => 'Carlos Cajero',
                'email' => 'cajero@restaurant.com',
                'password' => 'password123',
                'role' => 'cajero',
                'active' => true,
            ],
            [
                'name' => 'María Mesera',
                'email' => 'mesero@restaurant.com',
                'password' => 'password123',
                'role' => 'mesero',
                'active' => true,
            ],
            [
                'name' => 'Chef Juan',
                'email' => 'cocina@restaurant.com',
                'password' => 'password123',
                'role' => 'cocina',
                'active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
