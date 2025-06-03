<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGslChallanRollsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.gsl_challan_rolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gc_id');
            $table->foreign('gc_id')->references('id')->on('mbm_store_inventory.gsl_challans')->onDelete('cascade');
            $table->unsignedBigInteger('fcr_id');
            $table->foreign('fcr_id')->references('id')->on('mbm_store_inventory.fabric_color_rolls')->onDelete('restrict');
            $table->unsignedBigInteger('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('restrict');
            $table->unsignedBigInteger('unit_id');
            $table->integer('bin_id')->comment("Article ID");
            $table->integer('art_id')->comment("Article ID");
            $table->integer('pm_clr_id')->comment("Primary Color ID");
            $table->string('pm_clr_name');
            $table->string('pm_clr_addt_name')->nullable();
            $table->integer('pm_clr_code');
            $table->integer('aw_clr_id')->comment("After Wash Color ID");
            $table->string('aw_clr_name');
            $table->string('aw_clr_addt_name')->nullable();
            $table->integer('aw_clr_code');
            $table->integer('order_id');
            $table->integer('gi_order_id');
            $table->string('sup_roll_no')->nullable();
            $table->double('cutable_width')->nullable();
            $table->double('inv_width')->nullable();
            $table->double('act_width')->nullable();
            $table->double('inv_yds')->nullable();
            $table->double('act_yds')->nullable();
            $table->double('inv_mtr')->nullable();
            $table->double('st_inv_qty')->nullable();
            $table->double('st_inv_remaining_qty')->nullable();
            $table->string('lot_no')->nullable();
            $table->string('shrinkage_group')->nullable();
            $table->string('shade')->nullable();
            $table->tinyInteger('fp_status')->default(0)->comment('Four Point Status 0=No,1=Yes');
            $table->tinyInteger('wash_shrinkage_status')->default(0)->comment('Four Point Status 0=No,1=Yes');
            $table->unique(['gc_id','fcr_id'],'gc_fcr');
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
        Schema::dropIfExists('mbm_store_inventory.gsl_challan_rolls');
    }
}
