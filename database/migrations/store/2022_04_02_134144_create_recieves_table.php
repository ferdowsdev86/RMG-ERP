<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecievesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql_store')->create('recieves', function (Blueprint $table) {
            $table->id();
            $table->integer('unit_id');
            $table->integer('supplier_id');
            $table->string('invoice_no');
            $table->string('challan_no');
            $table->string('grn_no');
            $table->date('invoice_date');
            $table->date('challan_date');
            $table->date('store_date');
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
        Schema::connection('mysql_store')->dropIfExists('recieves');
    }
}
