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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->ulid('uid')->unique();
            $table->unsignedBigInteger('lead_id')->nullable(); // Can be linked to a lead
            // $table->unsignedBigInteger('customer_id')->nullable(); // Or a customer if converted
            $table->decimal('amount', 10, 2);
            $table->string('payment_mode')->nullable(); // Cash, Online, Cheque
            $table->string('receipt_no')->nullable();
            $table->date('booking_date');
            $table->date('commitment_date')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            
            $table->unsignedBigInteger('created_by')->default(0);
            $table->unsignedBigInteger('updated_by')->default(0);
            $table->timestamps();

            // $table->foreign('lead_id')->references('id')->on('leads')->onDelete('set null');
        });

        Schema::create('booking_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('meta_key');
            $table->longText('meta_value')->nullable();
            $table->unsignedBigInteger('created_by')->default(0);
            $table->unsignedBigInteger('updated_by')->default(0);
            $table->timestamps();
            
            $table->index(['booking_id', 'meta_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_metas');
        Schema::dropIfExists('bookings');
    }
};
