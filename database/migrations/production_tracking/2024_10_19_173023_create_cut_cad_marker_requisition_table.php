<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutCadMarkerRequisitionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_cad_marker_requisition', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("cpm_id")->comment('cut_plan_master table');
            $table->unsignedBigInteger("cp_marker_id")->comment('cut_plan_marker table');
            $table->tinyInteger("status")->comment('1=Pending,2=Complete');
            $table->integer("created_by")->nullable();
            $table->integer("updated_by")->nullable();
            $table->text("cp_marker_statements");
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
        Schema::dropIfExists('mbm_production.cut_cad_marker_requisition');
    }
}
