<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutPlanOrderColorAchieveConsumptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_plan_order_color_achieve_consumption', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("cpm_id")->comment('cut_plan_master table');
            $table->integer("order_id")->index('idx_order_id');
            $table->integer("clr_id")->index('idx_clr_id');
            $table->double('net_consumption')->nullable();
            $table->double('wastage_consumption')->nullable();
            $table->double('achieve_consumption')->nullable();
            $table->double('fabric_req_qty')->nullable();
            $table->double('cut_waste_pct')->nullable();
            $table->double('head_cut_pct')->nullable();
            $table->double('penal_defect')->nullable();
            $table->double('total_pct')->nullable();
            $table->unsignedInteger("created_by")->nullable();
            $table->unsignedInteger("updated_by")->nullable();
            $table->unique(['cpm_id','order_id','clr_id'],'cpm_order_clr');
            $table->timestamps();
            $table->foreign('cpm_id','fk_cpm')->references('id')->on('mbm_production.cut_plan_master')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_production.cut_plan_order_color_achieve_consumption');
    }
}
