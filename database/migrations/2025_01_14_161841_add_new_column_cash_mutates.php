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
        Schema::table('cash_mutates', function (Blueprint $table) {
            $table->integer('income')->nullable();
            $table->integer('expense')->nullable();
            $table->integer('denom_100k')->nullable();
            $table->integer('denom_75k')->nullable();
            $table->integer('denom_50k')->nullable();
            $table->integer('denom_20k')->nullable();
            $table->integer('denom_10k')->nullable();
            $table->integer('denom_500')->nullable();
            $table->integer('denom_200')->nullable();
            $table->integer('denom_100')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_mutates', function (Blueprint $table) {
            //
        });
    }
};
