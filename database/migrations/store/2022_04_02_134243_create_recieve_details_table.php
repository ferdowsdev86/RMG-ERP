<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecieveDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql_store')->create('recieve_details', function (Blueprint $table) {
            $table->id();
            $table->integer('item_id');
            $table->integer('uom_id');
            $table->integer('rack_id');
            $table->integer('invoice_id');
            $table->integer('qty');
            $table->string('description');
            $table->integer('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('mysql_store')->dropIfExists('recieve_details');
    }
}
