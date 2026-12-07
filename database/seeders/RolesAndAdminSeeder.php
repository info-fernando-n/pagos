<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permisos = [
            'ver dashboard',
            'ver hipotecario', 'crear hipotecario', 'editar hipotecario', 'eliminar hipotecario',
            'ver servicios', 'crear servicios', 'editar servicios', 'eliminar servicios',
            'exportar pdf',
            'gestionar usuarios',
        ];

        foreach ($permisos as $permiso)
        {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        $admin = Role::firstOrCreate(['name' => 'Administrador']);
        $admin->givePermissionTo(Permission::all());

        $operador = Role::firstOrCreate(['name' => 'Operador']);
        $operador->givePermissionTo([
            'ver dashboard',
            'ver hipotecario', 'crear hipotecario', 'editar hipotecario',
            'ver servicios', 'crear servicios', 'editar servicios',
            'exportar pdf',
        ]);

        $consultor = Role::firstOrCreate(['name' => 'Consultor']);
        $consultor->givePermissionTo([
            'ver dashboard', 'ver hipotecario', 'ver servicios', 'exportar pdf',
        ]);

        $user = User::firstOrCreate(
            ['email' => 'admin@pagos.cl'],
            [
                'name' => 'Administrador Casa',
                'password' => Hash::make('Admin1234*'),
                'email_verified_at' => now(),
            ]
        );
        $user->assignRole($admin);
    }
}
