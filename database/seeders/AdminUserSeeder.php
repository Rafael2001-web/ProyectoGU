<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $admin->roles()->attach(1); // Asignar rol admin

        $revisor = User::create([
            'name' => 'Revisor',
            'email' => 'revisor@example.com',
            'password' => Hash::make('password'),
        ]);

        $revisor->roles()->attach(2); // Asignar rol revisor

        $externo = User::create([
            'name' => 'Usuario Externo',
            'email' => 'externo@example.com',
            'password' => Hash::make('password'),
        ]);

        $externo->roles()->attach(3); // Asignar rol externo
    }
}