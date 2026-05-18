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
        Schema::create('followups', function (Blueprint $table) {
            $table->id();
            $table->ulid('uid')->unique();
            $table->unsignedBigInteger('ref_parent'); // lead id
            $table->string('rating');
            $table->string('status')->default('next_followup');
            $table->bigInteger('created_by')->default(0);
            $table->bigInteger('updated_by')->default(0);
            $table->timestamps();

            $table->foreign('ref_parent')
                ->references('id')->on('leads')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });

        Schema::create('followup_metas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ref_parent'); // followup id
            $table->string('meta_key');
            $table->string('meta_value');
            $table->string('status')->default('active');
            $table->bigInteger('created_by')->default(0);
            $table->bigInteger('updated_by')->default(0);
            $table->timestamps();

            $table->foreign('ref_parent')
                ->references('id')->on('followups')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop child first, then parent
        Schema::dropIfExists('followup_metas');
        Schema::dropIfExists('followups');
    }
};