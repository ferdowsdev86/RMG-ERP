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
        Schema::create('mbmcomm.fabric_colors', function (Blueprint $table) {
            $table->id();
            $table->integer('import_master_id');
            $table->foreign('import_master_id')->references('id')->on('mbmcomm.import_master')->onDelete('restrict');
            $table->integer('article_id')->comment("Article ID");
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
            $table->unique(['import_master_id','article_id','pm_clr_id'],'imp_art_clr');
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
        Schema::dropIfExists('mbmcomm.fabric_colors');
    }
}
