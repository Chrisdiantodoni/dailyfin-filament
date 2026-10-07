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
            $table->string('status_deadline')->nullable();
            $table->dateTime('deadline_time')->nullable();
        });
        Schema::table('validation_deposits', function (Blueprint $table) {
            $table->string('status_deadline')->nullable();
            $table->dateTime('deadline_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approval_validations', function (Blueprint $table) {
            //
        });
    }
};
