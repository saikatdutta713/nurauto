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
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('key_no')->nullable()->after('colour');
            $table->string('service_book_no')->nullable()->after('key_no');
            $table->string('battery_make')->nullable()->after('service_book_no');
            $table->string('battery_no')->nullable()->after('battery_make');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['key_no', 'service_book_no', 'battery_make', 'battery_no']);
        });
    }
};
