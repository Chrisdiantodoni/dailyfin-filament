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
        Schema::table('cs_service_spareparts', function (Blueprint $table) {
            $table->boolean('is_seen')->default(false);
        });
        Schema::table('cs_units', function (Blueprint $table) {
            $table->boolean('is_seen')->default(false);
        });
        Schema::table('cashier_deposits', function (Blueprint $table) {
            $table->boolean('is_seen_ops')->default(false);
            $table->boolean('is_seen_spv')->default(false);
        });
        Schema::table('cashier_takeout_moneys', function (Blueprint $table) {
            $table->boolean('is_seen_ops')->default(false);
            $table->boolean('is_seen_spv')->default(false);
        });
        Schema::table('cash_mutates', function (Blueprint $table) {
            $table->boolean('is_seen')->default(false);
        });
        Schema::table('validation_deposits', function (Blueprint $table) {
            $table->boolean('is_seen')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cs_service_spareparts', function (Blueprint $table) {
            //
        });
    }
};
