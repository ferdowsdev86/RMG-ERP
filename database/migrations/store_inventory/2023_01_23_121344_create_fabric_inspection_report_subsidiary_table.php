<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricInspectionReportSubsidiaryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_inspection_report_subsidiary', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inspection_id');
            $table->unsignedBigInteger('ins_fab_id');
            $table->integer('selvedge_center_shading_roll_check')->nullable();
            $table->integer('selvedge_center_shading_defective_roll')->nullable();
            $table->enum('selvedge_center_shading_result',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->integer('running_shading_roll_check')->nullable();
            $table->integer('running_shading_defective_roll')->nullable();
            $table->enum('running_shading_result',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->integer('print_check_bowing_roll_check')->nullable();
            $table->integer('print_check_bowing_defective_roll')->nullable();
            $table->enum('print_check_bowing_result',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->integer('selvedge_wavy_roll_check')->nullable();
            $table->integer('selvedge_wavy_defective_roll')->nullable();
            $table->enum('selvedge_wavy_result',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('mbm_store_inventory.fabric_inspection_report_subsidiary');
    }
}
