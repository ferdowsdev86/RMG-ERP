<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrElPaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_el_payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBiginteger('process_id')->index();
            $table->string('associate_id', 20)->index();
            $table->year('year')->index();
            $table->tinyInteger('ot_status');
            $table->float('gross');
            $table->float('basic');
            $table->float('house');
            $table->float('medical');
            $table->float('transport');
            $table->float('food');
            $table->float('previous_earn');
            $table->float('current_earn');
            $table->float('enjoy');
            $table->tinyInteger('pay_status');
            $table->string('pay_type',10);
            $table->string('bank_no',20)->nullable();
            $table->tinyInteger('emp_status');
            $table->float('total_day');
            $table->float('total_payable');
            $table->float('cash_payable')->default('0');
            $table->float('bank_payable')->default('0');
            $table->float('stamp')->default('0');
            $table->integer('unit_id');
            $table->integer('designation_id');
            $table->integer('sub_section_id');
            $table->integer('location_id');
            $table->date('disburse_date')->nullable();
            $table->timestamps();

            $table->foreign('process_id')->references('id')->on('hr_el_process');

            $table->unique(['process_id', 'associate_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hr_el_payment');
    }
}
