<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class BookingPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'create-booking',
            'view-booking-list',
            'view-booking'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $salesman = Role::where('name', 'salesman')->first();
        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $cre = Role::where('name', 'cre')->first();

        // Assign Permissions
        if ($admin) {
            $admin->givePermissionTo($permissions);
        }

        if ($manager) {
            $manager->givePermissionTo($permissions);
        }

        if ($accountant) {
            $accountant->givePermissionTo(['view-booking-list', 'view-booking']);
        }

        // Salesman and CRE can create bookings
        if ($salesman) {
            $salesman->givePermissionTo(['create-booking']);
        }
        
        if ($cre) {
            $cre->givePermissionTo(['create-booking']);
        }
    }
}
