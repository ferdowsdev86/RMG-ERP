<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmPiSizeDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('cm_pi_size_details'))
        {
            Schema::create('cm_pi_size_details', function (Blueprint $table) {
                $table->id();
                $table->integer('cm_pi_master_id');
                $table->integer('cm_pi_details_id');
                $table->integer('garment_qty');
                $table->integer('po_id');
                $table->integer('clr_id');
                $table->integer('size_id');
                $table->integer('shade_id');
                $table->integer('brand');
                $table->integer('tex_id');
                $table->float('unit_consumption');
                $table->float('pi_price');
                $table->integer('pi_qty');
                $table->float('pi_value');
                $table->string('description');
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
