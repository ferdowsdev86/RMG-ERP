<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricWashShrinkagesTable extends Migration
{

    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_wash_shrinkages', function (Blueprint $table) {
            $table->id();
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('cascade');
            $table->unsignedBigInteger('fcr_id')->comment("Fabric Color ID");
            $table->foreign('fcr_id')->references('id')->on('mbm_store_inventory.fabric_color_rolls')->onDelete('cascade');
            $table->string('before_wash_width')->nullable();
            $table->string('before_wash_length')->nullable();
            $table->string('length_1')->nullable();
            $table->string('length_2')->nullable();
            $table->string('length_3')->nullable();
            $table->string('width_1')->nullable();
            $table->string('width_2')->nullable();
            $table->string('width_3')->nullable();
            $table->string('avg_length')->nullable();
            $table->string('avg_width')->nullable();
            $table->string('shrinkage_length')->nullable();
            $table->string('shrinkage_width')->nullable();
            $table->string('serial')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.fabric_wash_shrinkages');
    }
}
