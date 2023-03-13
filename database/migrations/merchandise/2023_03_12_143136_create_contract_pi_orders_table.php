<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractPiOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('contract_pi_orders'))
        {
            Schema::create('contract_pi_orders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('contract_pi_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('stl_id');
                $table->string('order_code');
                $table->double('order_qty');
                $table->double('order_fob');
                $table->double('contract_fob');
                $table->double('contract_value');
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
        Schema::dropIfExists('contract_pi_orders');
    }
}
