<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricColorRollsTable extends Migration
{

    public function up()
    {
        Schema::create('mbm_store_inventory.fabric_color_rolls', function (Blueprint $table) {
            $table->id();
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('cascade');
            $table->unsignedBigInteger('fc_id')->comment("Fabric Color ID");
            $table->foreign('fc_id')->references('id')->on('mbm_store_inventory.fabric_colors')->onDelete('cascade');
            $table->unsignedBigInteger('inspection_result_id')->comment("Inspection Result");
            $table->foreign('inspection_result_id', 'fk_inspection_result')->references('id')->on('mbm_store_inventory.inspection_results')->onDelete('restrict');
            $table->integer('art_id')->nullable()->comment("Article ID");
            $table->integer('stl_id')->nullable();
            $table->integer('order_id')->nullable();
            $table->integer('unit_id')->nullable();
            $table->integer('po_id')->nullable();
            $table->string('roll_no')->unique();
            $table->string('sup_roll_no')->nullable();
            $table->double('cutable_width')->nullable();
            $table->double('inv_width')->nullable();
            $table->double('act_width')->nullable();
            $table->double('inv_yds')->nullable();
            $table->double('act_yds')->nullable();
            $table->double('inv_mtr')->nullable();
            $table->string('lot_no')->nullable();
            $table->string('shrinkage_group')->nullable();
            $table->string('shade')->nullable();
            $table->integer('total_point')->nullable();
            $table->double('avg_point')->nullable();
            $table->double('fabric_length')->nullable();
            $table->tinyInteger('fp_status')->default(0)->comment('Four Point Status 0=No,1=Yes');
            $table->string('fp_comment')->nullable()->comment("Four Point Inspection Comment");
            $table->integer('fp_by')->nullable()->comment("Four Point Inspected By");
            $table->date('fp_date')->nullable()->comment("Four Point Inspection Date");
            $table->integer('total_first_pt')->nullable();
            $table->integer('total_second_pt')->nullable();
            $table->integer('total_third_pt')->nullable();
            $table->integer('total_fourth_pt')->nullable();
            $table->integer('inv_point')->nullable();
            $table->double('inv_weight')->nullable();
            $table->double('inv_net_weight')->nullable();
            $table->double('fabric_width')->nullable();
            $table->double('fabric_width_first')->nullable();
            $table->double('fabric_width_middle')->nullable();
            $table->double('fabric_width_last')->nullable();
            $table->double('declaration_weight')->nullable();
            $table->double('physical_weight')->nullable();
            $table->double('weight')->nullable();
            $table->string('weight_remarks')->nullable();
            $table->double('fab_weight')->nullable();
            $table->date('weight_record_date')->nullable();
            $table->integer('roll_no_year_month')->nullable();
            $table->integer('roll_no_unique')->nullable();
            $table->string('avg_shrinkage_length')->nullable();
            $table->string('avg_shrinkage_width')->nullable();
            $table->tinyInteger('binable')->default(0)->comment("0=No,1=Yes");
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->unique(['gi_id','fc_id','roll_no'],'gi_fc_roll');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.fabric_color_rolls');
    }
}
