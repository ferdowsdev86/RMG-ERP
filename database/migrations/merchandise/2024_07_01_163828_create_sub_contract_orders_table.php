<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubContractOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('sub_contract_orders'))
        {
            Schema::create('sub_contract_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sub_contract_id');
                $table->unsignedBigInteger('order_id');
                $table->double('order_qty');
                $table->double('order_cm');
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
        Schema::dropIfExists('sub_contract_orders');
    }
}
