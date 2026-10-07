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
        Schema::create('cashier_takeout_moneys', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('dealer_code');
            $table->foreignUuid('user_id');
            $table->date('date_published');
            $table->integer('end_balance');
            $table->integer('money_put')->nullable();
            $table->integer('takeout_nominal');
            $table->boolean('is_revised');
            $table->integer('revised_ops_nominal')->nullable();
            $table->integer('revised_finance_nominal')->nullable();
            $table->enum('status', ['request', 'approve', 'reject'])->default('request');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_takeout_moneys');
    }
};
