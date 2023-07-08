<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirStationaryStockTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_stationary_stock', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hr_unit_id');
            $table->string('item_name');
            $table->string('uom')->nullable();
            $table->unsignedInteger('stock_qty');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('st_dir_stationary_stock');
    }
}
