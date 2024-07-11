<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebitNoteSampleShipmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('debit_note_sample_shipment'))
        {
            Schema::create('debit_note_sample_shipment', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('debit_note_id');
                $table->unsignedBigInteger('sample_shipment_id');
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
        Schema::dropIfExists('debit_note_sample_shipment');
    }
}
