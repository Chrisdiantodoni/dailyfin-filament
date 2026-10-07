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
        Schema::create('validation_deposits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date_published');
            $table->integer('nominal_deposit');
            $table->string('transaction_type');
            $table->string('customer_name');
            $table->string('bank_name');
            $table->text('description')->nullable();
            $table->foreignUuid('user_id');
            $table->date('deposit_date');
            $table->enum('status', ['request', 'approve', 'reject'])->default('request');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validation_deposits');
    }
};
