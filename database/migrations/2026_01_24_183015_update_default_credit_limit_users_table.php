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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('credit_limit', 15, 2)->default(100000)->change();
        });

        // Also update existing insurance agents who have 0 limit
        try {
            // Also update existing insurance agents who have 0 limit
            $agents = \App\Models\User::role('insurance-agent')->where('credit_limit', 0)->get();
            foreach($agents as $agent) {
                 $agent->credit_limit = 100000;
                 $agent->save();
            }
        } catch (\Throwable $e) {
            // Role might not exist, skip data update
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('credit_limit', 15, 2)->default(0)->change();
        });
    }
};
