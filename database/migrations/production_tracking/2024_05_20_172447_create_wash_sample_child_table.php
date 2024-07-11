<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWashSampleChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.wash_sample_child'))
        {
            Schema::create('mbm_production.wash_sample_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('wsm_id')->index();
                $table->unsignedBigInteger('b_id')->index();
                $table->unsignedBigInteger('stl_id')->index();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('po_id')->index();
                $table->unsignedBigInteger('clr_id')->index();
                $table->double('sample_qty')->index();
                $table->foreign('wsm_id')->references('id')->on('mbm_production.wash_sample_master')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_production.wash_sample_child');
    }
}
