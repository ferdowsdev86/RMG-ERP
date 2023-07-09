<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirMachinaryStockTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_machinary_stock', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['niddle', 'electric', 'maintanance']);
            $table->varchar('item_name');
            $table->varchar('model')->nullable();
            $table->varchar('type')->nullable();
            $table->varchar('uom')->nullable();
            $table->unsignedInteger('stock_qty');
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
        Schema::dropIfExists('st_dir_machinary_stock');
    }
}
