<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubContractWashPoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.sub_contract_wash_po', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sub_contract_wash_id');
            $table->string('buyer',50)->nullable();
            $table->string('item',50)->nullable();
            $table->string('style',50)->nullable();
            $table->string('color',100)->nullable();
            $table->integer('qty');
            $table->foreign('sub_contract_wash_id')->references('id')->on('mbm_production.sub_contract_washes')->onDelete('cascade');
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
        Schema::dropIfExists('mbm_production.sub_contract_wash_po');
    }
}
