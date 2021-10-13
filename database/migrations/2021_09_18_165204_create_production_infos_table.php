<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('production_infos', function (Blueprint $table) {
            $table->id();
            $table->string('unit',10)->nullable();
            $table->string('buyer',100)->nullable();
            $table->string('style',100)->nullable();
            $table->string('item',400)->nullable();
            $table->integer('smv');
            $table->string('po',100)->nullable();
            $table->integer('po_qty');
            $table->date('del_date');
            $table->string('mbm_order',100)->nullable();
            $table->string('color',100)->nullable();
            $table->integer('col_qty');
            $table->integer('day_cut');
            $table->integer('input_cut');
            $table->integer('sew_input');
            $table->integer('sew_output');
            $table->integer('wash_send');
            $table->integer('wash_received');
            $table->integer('fns_input');
            $table->integer('fns_output');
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
        Schema::dropIfExists('production_infos');
    }
}
