<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissions = [
            'view-vehicle',
            'create-vehicle',
            'edit-vehicle',
            'delete-vehicle',
            'view-sold-vehicle',
            'mark-sold-vehicle',
            'view-vehicle-stock',
            'manage-vehicle-stock',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign to Admin (All)
        $admin = \Spatie\Permission\Models\Role::where('name', 'admin')->first();
        if ($admin) {
            $admin->givePermissionTo($permissions);
        }

        // Assign to Manager
        $manager = \Spatie\Permission\Models\Role::where('name', 'manager')->first();
        if ($manager) {
            $manager->givePermissionTo([
                'view-vehicle',
                'create-vehicle',
                'edit-vehicle',
                'view-sold-vehicle',
                'view-vehicle-stock',
                'mark-sold-vehicle'
            ]);
        }

        // Assign to CRE & Salesman (View Only)
        $viewers = ['cre', 'salesman'];
        foreach ($viewers as $roleName) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo([
                    'view-vehicle',
                    'view-sold-vehicle',
                    'view-vehicle-stock'
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
