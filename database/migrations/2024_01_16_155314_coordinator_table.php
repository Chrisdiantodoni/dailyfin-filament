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
        Schema::create('coordinators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('dealer_code');
            $table->date('date_published');
            $table->integer('start_balance_cashier');
            $table->integer('end_balance_cashier');
            $table->integer('invoice_cashier');
            $table->integer('start_balance_mutates');
            $table->integer('end_balance_mutates');
            $table->integer('invoice_mutates');
            $table->enum('status', ['request', 'approve', 'reject'])->default('request');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coordinators');
    }
};
