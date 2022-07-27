<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmDadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cm_dad'))
        {
            Schema::create('mbmcomm.cm_dad', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('import_master_id');
                $table->unsignedBigInteger('bill_id');
                $table->unsignedBigInteger('bank_acceptance_id');
                $table->string('invoice_no')->unique();
                $table->string('days_of_int')->nullable();
                $table->float('int_rate')->nullable();
                $table->float('ex_rate')->nullable();
                $table->double('amount');
                $table->date('payment_date');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('cm_dad');
    }
}
