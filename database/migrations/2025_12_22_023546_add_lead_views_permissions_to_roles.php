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
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-today-new-leads',
            'view-today-followups',
            'view-overdue-leads'
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'admin' => $permissions,
            'manager' => $permissions,
            'cre' => $permissions,
            'salesman' => $permissions,
        ];

        foreach ($roles as $roleName => $perms) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($perms);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        $permissions = [
            'view-today-new-leads',
            'view-today-followups',
            'view-overdue-leads'
        ];

        $roles = ['admin', 'manager', 'cre', 'salesman'];
        
        foreach ($roles as $roleName) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
            if ($role) {
                $role->revokePermissionTo($permissions);
            }
        }

        foreach ($permissions as $permission) {
            $p = \Spatie\Permission\Models\Permission::where('name', $permission)->first();
            if ($p) {
                $p->delete();
            }
        }
    }
};
