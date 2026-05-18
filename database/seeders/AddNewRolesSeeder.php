<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AddNewRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'backoffice',
            'accountant',
            'insurance-agent'
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
            
            // Create specific view permission for this page
            $viewPermission = 'view-' . $roleName;
            Permission::firstOrCreate(['name' => $viewPermission]);

            // Assign this view permission to admin and the role itself (if they can view their own type?)
            // Usually admin and manager can view.
            $admin = Role::where('name', 'admin')->first();
            if ($admin) {
                $admin->givePermissionTo($viewPermission);
            }
            
            $manager = Role::where('name', 'manager')->first();
            if ($manager) {
                $manager->givePermissionTo($viewPermission);
            }
        }
    }
}
