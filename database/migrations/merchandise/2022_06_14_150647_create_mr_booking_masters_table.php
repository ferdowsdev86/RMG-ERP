<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrBookingMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_booking_masters'))
        {
            Schema::create('mr_booking_masters', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('mr_booking_id');
                $table->unsignedInteger('mr_buyer_b_id');
                $table->unsignedInteger('mr_supplier_sup_id');
                $table->double('total_booking_qty');
                $table->date('delivery_date')->nullable();
                $table->unsignedInteger('created_by');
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
        Schema::dropIfExists('mr_booking_masters');
    }
}
