<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricColorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_colors', function (Blueprint $table) {
            $table->id();
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('cascade');
            $table->integer('art_id')->comment("Article ID");
            $table->integer('pm_clr_id')->comment("Primary Color ID");
            $table->string('pm_clr_name');
            $table->string('pm_clr_addt_name');
            $table->integer('pm_clr_code');
            $table->integer('aw_clr_id')->comment("After Wash Color ID");
            $table->string('aw_clr_name');
            $table->string('aw_clr_addt_name');
            $table->integer('aw_clr_code');
            $table->integer('total_roll');
            $table->double('total_inv_yds');
            $table->double('total_inv_mtr');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->unique(['gi_id','art_id','pm_clr_id'],'gi_art_clr');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.fabric_colors');
    }
}
