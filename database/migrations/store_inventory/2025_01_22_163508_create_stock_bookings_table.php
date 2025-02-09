<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.stock_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('st_stock_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('bom_id');
            $table->unsignedBigInteger('subject_id');
            $table->string('subject_type');
            $table->double('booking_qty');
            $table->tinyInteger('delivery_status')->default(0)->comment('0=Pending,1=Partial,2=Complete');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->unique(['subject_id','subject_type'],'subject_ukey');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.stock_bookings');
    }
}
