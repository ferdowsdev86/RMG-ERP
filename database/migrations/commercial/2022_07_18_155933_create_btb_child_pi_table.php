<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBtbChildPiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.btb_child_pi'))
        {
            Schema::create('mbmcomm.btb_child_pi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('btb_master_id');
                $table->unsignedBigInteger('btb_child_id');
                $table->unsignedBigInteger('cm_pi_master_id');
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
        Schema::dropIfExists('btb_child_pi');
    }
}
