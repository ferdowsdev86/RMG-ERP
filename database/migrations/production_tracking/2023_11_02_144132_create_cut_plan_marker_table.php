<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutPlanMarkerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_plan_marker', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("cpm_id")->comment('cut_plan_master table');
            $table->string('marker_no');
            $table->string('cut_no');
            $table->integer('total_cut_qty')->nullable();
            $table->integer('total_plies')->nullable();
            $table->integer('total_item_qty')->nullable();
            $table->timestamps();
            $table->foreign('cpm_id')->references('id')->on('mbm_production.cut_plan_master')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cut_plan_marker');
    }
}
