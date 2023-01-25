<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricDefectInstructionPointTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_defect_instruction_point', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inspection_id');
            $table->unsignedBigInteger('ins_fab_id');
            $table->enum('relaxation_time',['0','1','2','3','4'])->default('0')->comment("0-N/A,1 = 48h,2 = 24h,3 = 12h,4 = 6h");
            $table->enum('selvedge_center_shading',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->enum('running_shading',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->enum('print_check_bowing',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->enum('shade_color',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->enum('selvedge_wavy',['0','1'])->default('0')->comment("0-None,1=Pass,2=Fail");
            $table->string('selvedge_wavy_remarks')->nullable();
            $table->string('shade_color_remarks')->nullable();
            $table->string('print_check_bowing_remarks')->nullable();
            $table->string('running_shading_remarks')->nullable();
            $table->string('selvedge_center_shading_remarks')->nullable();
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
        Schema::dropIfExists('mbm_store_inventory.fabric_defect_instruction_point');
    }
}
