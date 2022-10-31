<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmPiZipperDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('cm_pi_zipper_details'))
        {
            Schema::create('cm_pi_zipper_details', function (Blueprint $table) {
                $table->id();
                $table->integer('cm_pi_master_id');
                $table->integer('cm_pi_details_id');
                $table->string('size_name');
                $table->integer('qty');
                $table->integer('po_id');
                $table->integer('clr_id');
                $table->integer('tape_id');
                $table->string('size_length');
                $table->string('mr_product_size_name');
                $table->integer('mr_product_size_id');
                $table->float('unit_consumption');
                $table->float('pi_price');
                $table->integer('pi_qty');
                $table->float('pi_value');
                $table->string('teeth_color');
                $table->string('puller_color');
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
        Schema::dropIfExists('cm_pi_size_details');
    }
}
