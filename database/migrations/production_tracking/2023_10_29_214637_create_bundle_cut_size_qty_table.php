<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBundleCutSizeQtyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.bundle_cut_size_qty', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger("bcm_id")->comment('Bundle Cut Master ID');
            $table->unsignedInteger("bcs_id")->comment('Bundle Cut Size ID');
            $table->integer("qty")->nullable();
            $table->integer("bundle_no")->nullable();
            $table->integer("start_fly")->nullable();
            $table->integer("end_fly")->nullable();
            $table->string("shade",20)->nullable();
            $table->date("delivery_dt")->nullable();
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
        Schema::dropIfExists('bundle_cut_size_qty');
    }
}
