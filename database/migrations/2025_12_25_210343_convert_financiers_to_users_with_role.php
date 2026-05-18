<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create the 'financier' role
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'financier']);
        
        // Give permissions if needed - assuming basic user permissions for now or none specific yet.
        // We can update permissions later.

        // 2. Fetch all existing financiers
        $financiers = \Illuminate\Support\Facades\DB::table('financiers')->get();

        foreach ($financiers as $financier) {
            // Check if user with this email already exists
            $email = $financier->email;
            if (empty($email)) {
                // Generate a dummy email if empty because User requires email
                $email = \Illuminate\Support\Str::slug($financier->name) . '_' . $financier->uid . '@example.com';
            }

            // If email exists, we might have a conflict. For now, we reuse the user if it exists (doubtful), 
            // or we uniquify the email. Let's uniquify.
            $originalEmail = $email;
            $counter = 1;
            while (\App\Models\User::where('email', $email)->exists()) {
                $email = $counter . '_' . $originalEmail;
                $counter++;
            }

            // Create User or fetch existing
            $user = \App\Models\User::firstOrCreate(
                ['uid' => $financier->uid],
                [
                    'name' => $financier->name,
                    'email' => $email,
                    'password' => \Illuminate\Support\Facades\Hash::make('password'), 
                    'status' => $financier->status === 'deleted' ? 'inactive' : 'active',
                    'created_at' => $financier->created_at,
                    'updated_at' => $financier->updated_at,
                ]
            );

            // Assign Role
            $user->assignRole('financier');

            // 3. Migrate Metadata
            $creator = $financier->created_by ?? 0;

            // a. Move 'mobile' from column to meta
            if (!empty($financier->mobile)) {
                \Illuminate\Support\Facades\DB::table('user_metas')->updateOrInsert(
                    ['ref_parent' => $user->id, 'meta_key' => 'mobile'],
                    [
                        'meta_value' => $financier->mobile,
                        'status' => 'active',
                        'created_by' => $creator,
                        'updated_by' => $creator,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // b. Move existing financier_metas
            $metas = \Illuminate\Support\Facades\DB::table('financier_metas')
                        ->where('ref_parent', $financier->id)
                        ->get();

            foreach ($metas as $meta) {
                 \Illuminate\Support\Facades\DB::table('user_metas')->updateOrInsert(
                    ['ref_parent' => $user->id, 'meta_key' => $meta->meta_key],
                    [
                        'meta_value' => $meta->meta_value,
                        'status' => $meta->status ?? 'active',
                        'created_by' => $meta->created_by ?? $creator,
                        'updated_by' => $meta->updated_by ?? $creator,
                        'created_at' => $meta->created_at ?? now(),
                        'updated_at' => $meta->updated_at ?? now(),
                    ]
                );
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We generally don't delete users to preserve data integrity if this is reverted in production.
        // However, we could remove the role.
        
        // $role = \Spatie\Permission\Models\Role::where('name', 'financier')->first();
        // if ($role) {
        //     $role->delete();
        // }
    }
};
