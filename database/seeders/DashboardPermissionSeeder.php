<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DashboardPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define all dashboard permissions
        $permissions = [
            'view-card-total-leads',
            'view-card-today-leads',
            'view-card-today-new-leads',
            'view-card-today-followup',
            'view-card-hot-leads',
            'view-card-cold-leads',
            'view-card-deal-final',
            'view-card-deal-cancel',
            'view-card-today-tasks',
            'view-card-aged-stock',
            'view-chart-leads-rate',
            'view-chart-lead-stage',
            'view-lead-report'
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles that get ALL dashboard permissions
        $fullAccessRoles = ['admin', 'manager', 'cre'];
        
        foreach ($fullAccessRoles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }

        // Salesman Permissions (Limited View)
        $salesmanPermissions = [
            'view-card-total-leads',
            'view-card-today-leads',
            'view-card-today-new-leads',
            'view-card-hot-leads',
            'view-card-cold-leads',
            'view-card-today-tasks',
            'view-card-aged-stock',
            'view-chart-leads-rate',
            'view-lead-report'
        ];

        $salesmanRole = Role::where('name', 'salesman')->first();
        if ($salesmanRole) {
            $salesmanRole->givePermissionTo($salesmanPermissions);
        }
    }
}
