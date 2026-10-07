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
        Schema::create('approval_cs_cashiers', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('cs_service_spareparts_id');
            $table->foreignUuid('user_id');
            $table->string('description')->nullable();
            $table->enum('status', ['approve', 'request', 'reject'])->default('request');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_cs_cashiers');
    }
};
