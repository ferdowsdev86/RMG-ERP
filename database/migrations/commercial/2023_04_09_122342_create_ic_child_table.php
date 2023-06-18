<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIcChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ic_child'))
        {
            Schema::create('mbmcomm.ic_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('icm_id')->comment("ic master id");
                $table->unsignedBigInteger('btb_master_id');
                $table->double('payable_amount');
                $table->double('paid_amount');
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
        Schema::dropIfExists('mbmcomm.ic_child');
    }
}
