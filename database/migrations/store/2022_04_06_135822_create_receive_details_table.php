<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiveDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('receive_details')){
            Schema::connection('mysql_store')->create('receive_details', function (Blueprint $table) {
                $table->id();
                $table->integer('item_id');
                $table->integer('uom_id');
                $table->integer('rack_id');
                $table->integer('invoice_id');
                $table->integer('qty');
                $table->float('stock_qty')->default(0);
                $table->float('remaining_qty')->default(0);
                $table->string('description');
                $table->integer('price');
                $table->date('expire_date')->nullable();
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
        Schema::connection('mysql_store')->dropIfExists('receive_details');
    }
}
