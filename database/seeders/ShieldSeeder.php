<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class ShieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos para todos los recursos
        $resources = [
            'contacts::contact',
            'receivers::receiver', 
            'senders::sender',
            'users::user',
            'role'
        ];

        $permissions = [
            'view',
            'view_any',
            'create',
            'update',
            'restore',
            'restore_any',
            'replicate',
            'reorder',
            'delete',
            'delete_any',
            'force_delete',
            'force_delete_any'
        ];

        foreach ($resources as $resource) {
            foreach ($permissions as $permission) {
                $permissionName = $permission . '_' . $resource;
                Permission::firstOrCreate(['name' => $permissionName]);
            }
        }

        // Crear rol Super Admin
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);

        // Asignar todos los permisos al rol Super Admin
        $allPermissions = Permission::all();
        $superAdmin->syncPermissions($allPermissions);

        // Asignar rol Super Admin al usuario admin
        $user = User::where('email', 'admin@admin.com')->first();
        if ($user) {
            $user->assignRole('super_admin');
        }

        $this->command->info('Shield permissions and roles created successfully!');
        $this->command->info('Total permissions: ' . $allPermissions->count());
        $this->command->info('Super Admin role created and assigned to admin@admin.com');
    }
}