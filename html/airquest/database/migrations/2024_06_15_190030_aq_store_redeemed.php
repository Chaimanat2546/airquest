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
        Schema::create('aq_store_redeemed', function (Blueprint $table){
            $table->bigIncrements('sr_id')->primary();
            $table->timestamp('sr_timestamp');
            $table->integer('sr_points_redeemed');
            $table->unsignedBigInteger('u_id_store');
            $table->unsignedBigInteger('u_id_manager');
            $table->foreign('u_id_store')->references('u_id')->on('aq_users');
            $table->foreign('u_id_manager')->references('u_id')->on('aq_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aq_store_redeemed');
    }
};
