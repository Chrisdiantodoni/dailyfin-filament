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
        Schema::create('cashier_deposits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('dealer_code');
            $table->date('date_published');
            $table->foreignUuid('user_id');
            $table->integer('expense')->nullable();
            $table->integer('bank_deposit')->nullable();
            $table->integer('invoice')->nullable();
            $table->integer('start_balance');
            $table->integer('today_income');
            $table->integer('end_balance');
            $table->string('bank_name')->nullable();
            $table->integer('total_deposit');
            $table->enum('status', ['request', 'approve', 'reject'])->default('request');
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
        Schema::dropIfExists('cashier_deposits');
    }
};
