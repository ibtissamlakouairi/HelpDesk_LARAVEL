<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            // Admin
            [
                'name' => 'Admin',
                'email' => 'admin1@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'admin',
            ],

            // Agents
            [
                'name' => 'Agent 1',
                'email' => 'agent1@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'agent',
            ],
            [
                'name' => 'Agent 2',
                'email' => 'agent2@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'agent',
            ],
            [
                'name' => 'Agent 3',
                'email' => 'agent3@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'agent',
            ],

            // Techniciens
            [
                'name' => 'Technicien 1',
                'email' => 'technicien1@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'technicien',
            ],
            [
                'name' => 'Technicien 2',
                'email' => 'technicien2@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'technicien',
            ],
            [
                'name' => 'Technicien 3',
                'email' => 'technicien3@gmail.com',
                'password' => Hash::make('00000000'),
                'role' => 'technicien',
            ],
        ]);
    }
}
