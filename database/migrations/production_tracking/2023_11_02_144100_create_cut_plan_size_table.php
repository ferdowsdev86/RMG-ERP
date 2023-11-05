<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutPlanSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.cut_plan_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("cpm_id")->comment('cut_plan_master table');
            $table->string('inseam')->nullable();
            $table->unsignedInteger("size_id")->index()->comment('mr_product_size table');
            $table->string('size_no');
            $table->integer('size_order_qty')->nullable();
            $table->integer('size_exc_cut_qty')->nullable();
            $table->integer('size_plan_cut_qty')->nullable();
            $table->integer('size_balance_qty')->nullable();
            $table->integer('size_actual_cut_qty')->nullable();
            $table->double('size_cut_prctg')->nullable();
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
        Schema::dropIfExists('cut_plan_size');
    }
}
