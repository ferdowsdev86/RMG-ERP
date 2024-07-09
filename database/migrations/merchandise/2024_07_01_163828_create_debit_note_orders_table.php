<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebitNoteOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('debit_note_orders'))
        {
            Schema::create('debit_note_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('debit_note_id');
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
        Schema::dropIfExists('debit_note_orders');
    }
}
