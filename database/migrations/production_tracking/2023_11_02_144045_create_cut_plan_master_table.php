<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutPlanMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_plan_master', function (Blueprint $table) {
            $table->id();
            $table->string('code',50)->unique();
            $table->unsignedInteger("b_id")->index()->comment('mr_buyer table');
            $table->unsignedInteger("stl_id")->index()->comment('mr_style table');
            $table->string('stl_description')->nullable();
            $table->unsignedInteger("order_id")->index()->comment('mr_order table');
            $table->unsignedInteger("clr_id")->index()->comment('mr_material_color table');
            $table->integer("clr_qty");
            $table->double("excess_cut_prctg")->nullable();
            $table->double("total_order_size_qty")->nullable();
            $table->double("total_exc_cut_qty")->nullable();
            $table->double("total_plan_cut_qty")->nullable();
            $table->double("total_plan_cut_prctg")->nullable();
            $table->integer("total_marker_cut_qty")->nullable();
            $table->integer("total_marker_balance_qty")->nullable();
            $table->integer("total_marker_actual_qty")->nullable();
            $table->integer("total_marker_plies")->nullable();
            $table->integer("total_marker_item_qty")->nullable();
            $table->unsignedInteger("created_by")->nullable();
            $table->unsignedInteger("updated_by")->nullable();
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
        Schema::dropIfExists('cut_plan_master');
    }
}
