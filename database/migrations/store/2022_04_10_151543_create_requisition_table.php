<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('requisition')){
            Schema::connection('mysql_store')->create('requisition', function (Blueprint $table) {
                $table->id();
                $table->integer('unit_id');
                $table->integer('department_id');
                $table->string('requisition_no');
                $table->date('requisition_date');
                $table->text('remarks');
                $table->tinyInteger('status');
                $table->tinyInteger('delivery_status');
                $table->integer('approve_by');
                $table->integer('created_by');
                $table->integer('updated_by');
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
        Schema::connection('mysql_store')->dropIfExists('requisition');

    }
}
