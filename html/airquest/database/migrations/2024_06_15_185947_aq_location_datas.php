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
        Schema::create('aq_location_data', function (Blueprint $table){
            $table->bigIncrements('ld_id')->primary();
            $table->timestamp('ld_timestamp');
            $table->string('ld_image_path');
            $table->integer('ld_aqi_value');
            $table->integer('ld_hu_value');
            $table->integer('ld_tp_value');
            $table->integer('ld_pr_value');
            $table->float('ld_ws_value');
            $table->integer('ld_wd_value');
            $table->string('ld_image_title');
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
        Schema::dropIfExists('aq_location_data');
    }

};
