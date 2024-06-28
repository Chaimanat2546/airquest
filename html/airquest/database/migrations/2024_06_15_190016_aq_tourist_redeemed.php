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
        Schema::create('aq_tourist_redeemed', function (Blueprint $table){
            $table->bigIncrements('tr_id')->primary();
            $table->timestamp('tr_timestamp');
            $table->integer('tr_points_redeemed');
            $table->unsignedBigInteger('u_id_tourist');
            $table->unsignedBigInteger('u_id_store');
            $table->foreign('u_id_tourist')->references('u_id')->on('aq_users');
            $table->foreign('u_id_store')->references('u_id')->on('aq_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aq_tourist_redeemed');
    }
};
