<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWashSamplePoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.wash_sample_po'))
        {
            Schema::create('mbm_production.wash_sample_po', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('b_id')->index();
                $table->unsignedBigInteger('stl_id')->index();
                $table->string('stl_no')->index();
                $table->unsignedBigInteger('order_id')->index();
                $table->string('order_code')->index();
                $table->unsignedBigInteger('po_id')->index();
                $table->string('po_no')->index();
                $table->unsignedBigInteger('clr_id')->index();
                $table->string('clr_name')->index();
                $table->string('clr_code')->index();
                $table->string('clr_addt_name')->index();
                $table->unsignedBigInteger('cnt_id')->index();
                $table->string('cnt_name')->index();
                $table->date('po_ex_fty')->index();
                $table->double('po_qty');
                $table->double('sample_qty')->index();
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
        Schema::dropIfExists('mbm_production.wash_sample_po');
    }
}
