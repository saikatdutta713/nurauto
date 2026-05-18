<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddDealerPermissions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view-dealer',
            'create-dealer',
            'edit-dealer',
            'delete-dealer',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Give all permissions to admin
        $admin = Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->givePermissionTo($permissions);
        }

        // Give view/create/edit to manager/salesman?
        // Let's just give to admin and manager for now
        $manager = Role::where('name', 'manager')->first();
        if ($manager) {
            $manager->givePermissionTo(['view-dealer', 'create-dealer', 'edit-dealer', 'delete-dealer']);
        }
    }
}
