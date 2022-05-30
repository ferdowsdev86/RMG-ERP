<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('stocks')){
            Schema::connection('mysql_store')->create('stocks', function (Blueprint $table) {
                $table->id();
                $table->integer('item_id');
                $table->integer('rack_id');
                $table->integer('uom_id');
                $table->integer('total_qty');
                $table->integer('loan_qty');
                $table->integer('price');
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
        Schema::connection('mysql_store')->dropIfExists('stocks');
    }
}
