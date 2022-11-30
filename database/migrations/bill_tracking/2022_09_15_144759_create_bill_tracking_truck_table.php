<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillTrackingTruckTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_bt.bill_tracking_truck'))
        {
        Schema::create('mbm_bt.bill_tracking_truck', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_recieve_id')->nullable();
            $table->string('truck_no')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('mbm_bt.bill_tracking_truck');
    }
}
