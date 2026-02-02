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
        Schema::create('aq_checkpoint_list', function (Blueprint $table){
            $table->bigIncrements('cl_id')->primary();
            $table->string('cl_name');
            $table->float('cl_lat');
            $table->float('cl_long');
            $table->string('cl_template_image');
            $table->unsignedBigInteger('rg_id');
            $table->foreign('rg_id')->references('rg_id')->on('aq_regions');
            $table->timestamps();
        });
        Schema::create('aq_tourist_checkpoints', function (Blueprint $table){
            $table->bigIncrements('tc_id')->primary();
            $table->unsignedBigInteger('u_id');
            $table->foreign('u_id')->references('u_id')->on('aq_users');
            $table->unsignedBigInteger('cl_id');
            $table->foreign('cl_id')->references('cl_id')->on('aq_checkpoint_list');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aq_checkpoint_list');
        Schema::dropIfExists('aq_tourist_checkpoints');
    }
};
