<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWashBalanceChildsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.wash_balance_childs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wash_balance_id');
            $table->unsignedBigInteger('po_id')->index();
            $table->integer('send_qty')->nullable();
            $table->integer('rcvd_qty')->nullable();
            $table->foreign('wash_balance_id')->references('id')->on('mbm_production.wash_balances')->onDelete('cascade');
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
        Schema::dropIfExists('mbm_production.wash_balance_childs');
    }
}
