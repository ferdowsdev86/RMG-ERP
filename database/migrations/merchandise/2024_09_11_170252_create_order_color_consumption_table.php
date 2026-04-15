<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderColorConsumptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_color_consumption', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('clr_id');
            $table->integer('item_id');
            $table->double('bulk_consumption');
            $table->unique(['order_id','clr_id'],'order_clr');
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
        Schema::dropIfExists('order_color_consumption');
    }
}
