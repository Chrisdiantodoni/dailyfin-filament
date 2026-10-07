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
        Schema::create('cs_service_spareparts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('dealer_code');
            $table->foreignUuid('user_id');
            $table->foreignId('service_sparepart_dtl')->nullable();
            $table->date('date_published');
            $table->integer('total_expense');
            $table->integer('total_income');
            $table->enum('status', ['approve', 'request', 'reject'])->default('request');
            $table->string('approval_type');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cs_service_spareparts');
    }
};
