<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Define new permissions for sidebar items
        $permissions = [
            'view-lead-customers',
            'view-vehicle',
            'view-service-request',
            'view-financier',
        ];

        foreach ($permissions as $permission) {
            if (!Permission::where('name', $permission)->exists()) {
                Permission::create(['name' => $permission, 'guard_name' => 'web']);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We usually don't delete permissions in down() to avoid data loss on rollback, 
        // but for strict reversibility:
        // Permission::whereIn('name', ['view-lead-customers', 'view-vehicle', 'view-service-request', 'view-financier'])->delete();
    }
};
