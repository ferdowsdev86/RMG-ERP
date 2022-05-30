<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvLoanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('inv_loan')){
            Schema::connection('mysql_store')->create('inv_loan', function (Blueprint $table) {
                $table->id();
                $table->integer('unit_id');
                $table->integer('buyer_id');
                $table->integer('loan_no');
                $table->string('remarks');
                $table->string('loan_type');
                $table->nullableMorphs('subject', 'subject');
                $table->date('loan_date');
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
        Schema::connection('mysql_store')->dropIfExists('inv_loan');
    }
}
