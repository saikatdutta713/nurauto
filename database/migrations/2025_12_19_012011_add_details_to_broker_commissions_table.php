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
        Schema::table('broker_commissions', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('broker_id');
            $table->string('payment_mode')->default('cash')->after('status'); // cash, online
            $table->string('receipt_file')->nullable()->after('payment_mode');
            
            // Foreign key constraint (optional, but good practice if customer_id links to users)
            // Assuming customers are in 'users' table
            $table->foreign('customer_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('broker_commissions', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['customer_id', 'payment_mode', 'receipt_file']);
        });
    }
};
