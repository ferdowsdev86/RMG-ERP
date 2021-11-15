<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrBillSettingsTable extends Migration
{
    public function up()
    {
    	if(!Schema::hasTable('hr_bill_settings'))
        {
	        Schema::create('hr_bill_settings', function (Blueprint $table) {
				$table->id();
				$table->integer('unit_id');
				$table->string('code',20)->nullable();
				$table->unsignedInteger('bill_type_id');
				$table->float('amount');
				$table->tinyInteger('pay_type');
				$table->string('duration',20);
				$table->tinyInteger('as_ot');
				$table->date('start_date');
				$table->date('end_date')->nullable();
				$table->tinyInteger('status')->default('1');
				$table->integer('created_by')->nullable();
				$table->integer('updated_by')->nullable();
				$table->timestamps();
				
				$table->unique('unit_id', 'code', 'bill_type_id', 'status');
				$table->foreign('bill_type_id', 'FK_bill_type_id_from_bill_type_table')->references('id')->on('hr_bill_type');

	        });
	    }
    }

    public function down()
    {
        Schema::dropIfExists('hr_bill_settings');
    }
}