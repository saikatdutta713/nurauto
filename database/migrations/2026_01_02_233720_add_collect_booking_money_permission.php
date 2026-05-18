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
            'collect-booking-money',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign to roles
        $roles = [
            'admin' => $permissions,
            'accountant' => $permissions,
            'backoffice' => $permissions,
        ];

        foreach ($roles as $roleName => $perms) {
            $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName]);
            $role->givePermissionTo($perms);
        }
    }

    public function down(): void
    {
        $permissions = [
            'collect-booking-money',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::where('name', $permission)->delete();
        }
    }
};
