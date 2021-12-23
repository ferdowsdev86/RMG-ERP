<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrBillTypeTable extends Migration
{
    public function up()
    {
    	if(!Schema::hasTable('hr_bill_type'))
        {
	        Schema::create('hr_bill_type', function (Blueprint $table) {
				$table->bigIncrements('id');
				$table->text('name')->unique();
				$table->string('bangla_name',100)->nullable();
				$table->tinyInteger('status')->default('1');
				$table->timestamp('deleted_at')->nullable();
				$table->integer('created_by')->nullable();
				$table->integer('updated_by')->nullable();
				$table->timestamps();

	        });
	    }
    }

    public function down()
    {
        Schema::dropIfExists('hr_bill_type');
    }
}