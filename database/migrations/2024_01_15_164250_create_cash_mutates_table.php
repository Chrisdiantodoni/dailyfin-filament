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
        Schema::create('cash_mutates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('invoice_nominal')->nullable();
            $table->integer('start_balance');
            $table->integer('end_balance');
            $table->string('approval_type');
            $table->text('description')->nullable();
            $table->enum('status', ['request', 'approve', 'reject'])->default('request');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_mutates');
    }
};
