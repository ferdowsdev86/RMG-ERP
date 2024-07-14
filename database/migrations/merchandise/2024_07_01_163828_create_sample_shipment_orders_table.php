<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSampleShipmentOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('sample_shipment_orders'))
        {
            Schema::create('sample_shipment_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sample_shipment_id');
                $table->unsignedBigInteger('order_id');
                $table->double('order_qty');
                $table->double('order_fob');
                $table->double('value');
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
        Schema::dropIfExists('sample_shipment_orders');
    }
}
