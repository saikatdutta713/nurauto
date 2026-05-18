<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Define all permissions
        $permissions = [
            'view-user',
            'create-user',
            'edit-user',
            'delete-user',
            'view-broker',
            'create-broker',
            'edit-broker',
            'delete-broker',
            'view-lead',
            'create-lead',
            'edit-lead',
            'delete-lead',
            'view-followup',
            'create-followup',
            'view-task',
            'create-task',
            'edit-task',
            'delete-task',
            'finish-task',
            'manage-roles',
            'view-insurance-agent',
            'view-rto-dashboard',
            // Financier permissions
            'view-financier',
            'view-financier-dashboard',
            // Dashboard permissions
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
            'view-lead-report',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $rolePermissions = [
            'admin' => [
                'view-user',
                'create-user',
                'edit-user',
                'delete-user',
                'view-broker',
                'create-broker',
                'edit-broker',
                'delete-broker',
                'view-lead',
                'create-lead',
                'edit-lead',
                'delete-lead',
                'view-followup',
                'create-followup',
                'view-task',
                'create-task',
                'edit-task',
                'delete-task',
                'finish-task',
                'manage-roles',
                'view-insurance-agent',
                'view-rto-dashboard',
                // Financier permissions
                'view-financier',
                'view-financier-dashboard',
                // Dashboard permissions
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
                'view-lead-report',
            ],
            'manager' => [
                'create-user',
                'edit-user',
                'view-broker',
                'create-broker',
                'edit-broker',
                'delete-broker',
                'view-lead',
                'create-lead',
                'edit-lead',
                'delete-lead',
                'view-followup',
                'create-followup',
                'view-task',
                'finish-task',
                // Dashboard permissions
                'view-card-total-leads',
                'view-card-today-leads',
                'view-card-today-new-leads',
                'view-card-today-followup',
                'view-card-hot-leads',
                'view-card-cold-leads',
                'view-card-deal-final',
                'view-card-deal-cancel',
                'view-card-today-tasks',
                'view-chart-leads-rate',
                'view-chart-lead-stage',
                'view-lead-report',
            ],
            'cre' => [
                'create-user',
                'edit-user',
                'view-lead',
                'edit-lead',
                'view-followup',
                'create-followup',
                'view-task',
                'finish-task',
                'view-broker',
                'create-broker',
                // Dashboard permissions
                'view-card-total-leads',
                'view-card-today-leads',
                'view-card-today-followup',
                'view-lead-report',
            ],
            'salesman' => [
                'edit-user',
                'view-broker',
                'create-broker',
                'edit-broker',
                'delete-broker',
                'view-lead',
                'create-lead',
                'edit-lead',
                'delete-lead',
                'view-followup',
                'view-task',
                'finish-task',
                // Dashboard permissions
                'view-card-total-leads',
                'view-card-today-leads',
                'view-card-today-followup',
                'view-card-hot-leads',
                'view-card-cold-leads',
            ],
            'customer' => [
                'edit-user',
            ],
            'rto-agent' => [
                'view-rto-dashboard',
            ],
            'financier' => [
                'view-financier-dashboard',
            ],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($perms);
        }
    }
}