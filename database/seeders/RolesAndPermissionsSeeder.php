<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
//use Illuminate\Database\Seeder;


class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Crear permisos
        $permissions = [
            'entidades-list',
            'entidades-create',
            'entidades-edit',
            'entidades-delete',
            'planes-list',
            'planes-create',
            'planes-edit',
            'planes-delete',
            'planes-approve'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'description' => $permission]);
        }

        // Crear roles y asignar permisos
        $admin = Role::create(['name' => 'admin', 'description' => 'Administrador']);
        $admin->permissions()->sync(
            Permission::whereIn('name', $permissions)->pluck('id')
        );

        $revisor = Role::create(['name' => 'revisor', 'description' => 'Revisor de planes']);
        $revisor->permissions()->sync(
            Permission::whereIn('name', ['planes-list', 'planes-approve'])->pluck('id')
        );

        $externo = Role::create(['name' => 'externo', 'description' => 'Usuario externo']);
        $externo->permissions()->sync(
            Permission::whereIn('name', ['planes-list', 'planes-create'])->pluck('id')
        );
    }
}