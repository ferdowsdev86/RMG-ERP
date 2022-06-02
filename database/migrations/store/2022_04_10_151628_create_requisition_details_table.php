<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('requisition_details')){
            Schema::connection('mysql_store')->create('requisition_details', function (Blueprint $table) {
                $table->id();
                $table->integer('requisition_id');
                $table->integer('item_id');
                $table->integer('machine_id');
                $table->integer('uom_id');
                $table->integer('qty');
                $table->float('receive_qty');
                $table->text('description');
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
        Schema::connection('mysql_store')->dropIfExists('requisition_details');
    }
}
