<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos
        $permissions = Permission::getDefaultPermissions();
        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }

        // Crear roles
        $roles = Role::getDefaultRoles();
        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
            
            // Actualizar permisos si el rol ya existe
            if ($role->wasRecentlyCreated === false) {
                $role->update(['permissions' => $roleData['permissions']]);
            }
        }

        // Crear usuario administrador por defecto
        $adminRole = Role::where('name', 'admin')->first();
        
        if ($adminRole && !User::where('email', 'admin@areplay.com')->exists()) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@areplay.com',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
                'is_active' => true
            ]);
        }

        // Crear usuario empleado de ejemplo
        $employeeRole = Role::where('name', 'employee')->first();
        
        if ($employeeRole && !User::where('email', 'empleado@areplay.com')->exists()) {
            User::create([
                'name' => 'Empleado Ejemplo',
                'email' => 'empleado@areplay.com',
                'password' => Hash::make('empleado123'),
                'role_id' => $employeeRole->id,
                'is_active' => true
            ]);
        }

        // Crear usuario cajero de ejemplo
        $cashierRole = Role::where('name', 'cashier')->first();
        
        if ($cashierRole && !User::where('email', 'cajero@areplay.com')->exists()) {
            User::create([
                'name' => 'Cajero Ejemplo',
                'email' => 'cajero@areplay.com',
                'password' => Hash::make('cajero123'),
                'role_id' => $cashierRole->id,
                'is_active' => true
            ]);
        }
    }
}