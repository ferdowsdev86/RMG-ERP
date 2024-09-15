<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInspectionResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.inspection_results', function (Blueprint $table) {
            $table->id();
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('cascade');
            $table->integer('art_id')->comment("Article ID");
            $table->integer('clr_id')->comment("Primary Color ID");
            $table->tinyInteger('fp_passed')->default(0)->comment("Four Point Passed 0=No,1=Yes");
            $table->tinyInteger('weight_passed')->default(0)->comment("Weight Record Passed 0=No,1=Yes");
            $table->tinyInteger('subsidiary_passed')->default(0)->comment("Subsidiary Passed 0=No,1=Yes");
            $table->tinyInteger('binable')->default(0)->comment("0=No,1=Yes");
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->unique(['gi_id','art_id','clr_id'],'gi_art_clr');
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
        Schema::dropIfExists('mbm_store_inventory.inspection_results');
    }
}
