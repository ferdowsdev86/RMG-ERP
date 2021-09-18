<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderPoInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_po_infos', function (Blueprint $table) {
            $table->id();
            $table->string('mbm_order',10)->nullable();
            $table->string('po_code',10)->nullable();
            $table->string('po_nbr',10)->nullable();
            $table->string('country',10)->nullable();
            $table->string('userid',10)->nullable();
            $table->date('inputdt');
            $table->string('edp',10)->nullable();
            $table->integer('qty');
            $table->date('po_gdd');
            $table->string('mon',10)->nullable();
            $table->string('yr',10)->nullable();
            $table->integer('po_fob');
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
        Schema::dropIfExists('order_po_infos');
    }
}
