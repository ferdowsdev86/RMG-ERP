<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricFourPointDefectsTable extends Migration
{

    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_four_point_defects', function (Blueprint $table) {
            $table->id();
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('cascade');
            $table->unsignedBigInteger('fcr_id')->comment("Fabric Color ID");
            $table->foreign('fcr_id')->references('id')->on('mbm_store_inventory.fabric_color_rolls')->onDelete('cascade');
            $table->unsignedBigInteger('defect_point_id')->comment("Fabric Color ID");
            $table->foreign('defect_point_id','fk_st_defect_point')->references('id')->on('mbm_store_inventory.st_defect_point')->onDelete('restrict');
            $table->integer('first_point')->nullable();
            $table->integer('second_pointt')->nullable();
            $table->integer('third_pointt')->nullable();
            $table->integer('fourth_pointt')->nullable();
            $table->string('solution')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->unique(['gi_id','fcr_id','defect_point_id'],'gi_fcr_defect');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.fabric_four_point_defects');
    }
}
