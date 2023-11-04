<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutPlanPoSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_plan_po_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("cpm_id")->comment('cut_plan_master table');
            $table->unsignedInteger("po_id")->index()->comment('mr_purchase_order table');
            $table->unsignedInteger("size_id")->index()->comment('mr_product_size table');
            $table->string('size_no')->nullable();
            $table->integer('size_qty')->nullable();
            $table->string('inseam')->nullable();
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
        Schema::dropIfExists('cut_plan_po_size');
    }
}
