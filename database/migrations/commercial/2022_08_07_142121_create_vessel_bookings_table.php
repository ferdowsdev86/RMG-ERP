<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVesselBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cm_vessel_bookings'))
        {
        Schema::create('mbmcomm.cm_vessel_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('unit_id');
            $table->unsignedBigInteger('buyer_id');
            $table->tinyInteger('date_type')->comment('1=week,2=range');
            $table->date('to_date')->nullable();;
            $table->date('from_date')->nullable();;
            $table->string('week_no')->nullable();;
            $table->string('booking_no');
            $table->date('booking_date');
            $table->date('good_handover_date');
            $table->string('shipping_name');
            $table->string('shipping_line');
            $table->integer('booking_qty');
            $table->integer('total_po');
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
        Schema::dropIfExists('vessel_bookings');
    }
}
