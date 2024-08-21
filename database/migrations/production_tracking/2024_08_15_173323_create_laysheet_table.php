<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaysheetTable extends Migration
{

    public function up()
    {
        Schema::create('mbm_production.laysheet', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('unit_id')->comment("Hr Unit ID");
            $table->unsignedBigInteger('cpm_id')->comment("Cut Plan Master ID");
            $table->foreign('cpm_id')->references('id')->on('mbm_production.cut_plan_master')->onDelete('restrict');
            $table->unsignedBigInteger('cp_marker_id')->comment("Cut Plan Marker ID");
            $table->foreign('cp_marker_id')->references('id')->on('mbm_production.cut_plan_marker')->onDelete('restrict');
            $table->unsignedBigInteger('cpms_id')->comment("Cut Plan Marker Statement ID");
            $table->foreign('cpms_id')->references('id')->on('mbm_production.cut_plan_marker_statement')->onDelete('restrict');
            $table->date('laysheet_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal("marker_width",8,2);
            $table->decimal("marker_efficiency",8,2);
            $table->integer("marker_length_yds");
            $table->double("marker_length_inch");
            $table->double("marker_length");
            $table->integer("lay_length_yds");
            $table->double("lay_length_inch");
            $table->double("lay_length");
            $table->double("consumption");
            $table->double("total_fabric_qty");
            $table->integer("total_lay");
            $table->double("total_fabric_used_qty");
            $table->double("total_fabric_remaining_qty")->nullable();
            $table->double("total_fabric_short_qty")->nullable();
            $table->double("total_cut_qty")->nullable();
            $table->double("total_fabric_cutting_qty")->nullable();
            $table->string("pattern_group")->nullable();
            $table->json("sg_group")->nullable();
            $table->json("history")->nullable();
            $table->tinyInteger('status')->default(0)->comment("0=Pending,1=Sent For Approval,2=Approved,3=Rejected");
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string("notified_ids")->nullable();
            $table->unsignedBigInteger('causer_id')->nullable();
            $table->unique(['cpm_id','cp_marker_id','cpms_id']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mbm_production.laysheet');
    }
}
