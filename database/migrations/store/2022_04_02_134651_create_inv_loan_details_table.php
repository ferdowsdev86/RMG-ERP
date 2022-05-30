<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvLoanDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('inv_loan_details')){
            Schema::connection('mysql_store')->create('inv_loan_details', function (Blueprint $table) {
                $table->id();
                $table->integer('loan_id');
                $table->integer('item_id');
                $table->integer('uom_id');
                $table->integer('qty');
                $table->string('description');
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
        Schema::connection('mysql_store')->dropIfExists('inv_loan_details');
    }
}
