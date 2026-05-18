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
        Schema::dropIfExists('vehicle_metas'); // Clean slate
        
        Schema::create('vehicle_metas', function (Blueprint $table) {
            $table->id();
            // Use integer to match vehicles.id (int(11))
            $table->integer('vehicle_id'); 
            $table->string('meta_key');
            $table->longText('meta_value')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'meta_key']);
            
            // Manually define FK to match signed integer
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_metas');
    }
};
