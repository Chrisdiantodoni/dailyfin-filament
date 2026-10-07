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
            $table->integer('denom_5k')->nullable();
            $table->integer('denom_2k')->nullable();
            $table->integer('denom_1k')->nullable();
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
