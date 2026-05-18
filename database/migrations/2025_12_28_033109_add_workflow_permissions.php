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
        // 1. Defined Permissions
        $permissions = [
            // Backoffice
            'view-converted-customers',
            'initiate-dealer-payment',
            'initiate-insurance',
            'assign-insurance-agent',
            'initiate-registration',
            
            // Accountant
            'view-dealer-payments',
            'create-dealer-payment',
            'view-finance-disbursements',
            'confirm-finance-disbursement',

            // Insurance Agent
            'view-insurance-dashboard',
            'upload-insurance-docs',
            
            // Financier
            'view-financier-dashboard',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Assign Permissions to Roles
        
        // Backoffice / Admin
        $backofficeRoles = \Spatie\Permission\Models\Role::whereIn('name', ['backoffice', 'admin'])->get();
        foreach ($backofficeRoles as $role) {
            $role->givePermissionTo([
                'view-converted-customers',
                'initiate-dealer-payment',
                'initiate-insurance',
                'assign-insurance-agent',
                'initiate-registration',
            ]);
        }

        // Accountant
        $accountant = \Spatie\Permission\Models\Role::where('name', 'accountant')->first();
        if ($accountant) {
            $accountant->givePermissionTo([
                'view-dealer-payments',
                'create-dealer-payment',
                'view-finance-disbursements',
                'confirm-finance-disbursement',
            ]);
        }

        // Insurance Agent
        $insuranceAgent = \Spatie\Permission\Models\Role::where('name', 'insurance-agent')->first();
        if ($insuranceAgent) {
            $insuranceAgent->givePermissionTo([
                'view-insurance-dashboard',
                'upload-insurance-docs',
            ]);
        }

        // Financier
        $financier = \Spatie\Permission\Models\Role::where('name', 'financier')->first();
        if ($financier) {
            $financier->givePermissionTo([
                'view-financier-dashboard',
            ]);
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
