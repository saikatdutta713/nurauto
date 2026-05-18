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
        // Remove redundant permission
        \Spatie\Permission\Models\Permission::where('name', 'view-booking')->delete();
    }

    public function down(): void
    {
        // Re-create it if rollback (optional, but good for reversibility)
        \Spatie\Permission\Models\Permission::create(['name' => 'view-booking']);
        
        // Re-assign to accountant/admin if needed, but for now just creating is enough for restoration
    }
};
