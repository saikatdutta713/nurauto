<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RevokeCreateFinancierPermission extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permission to remove
        $permissionName = 'create-financier';
        
        $permission = Permission::where('name', $permissionName)->first();
        
        if ($permission) {
            $permission->delete();
            $this->command->info("Permission '{$permissionName}' deleted.");
        } else {
            $this->command->info("Permission '{$permissionName}' not found.");
        }
    }
}
