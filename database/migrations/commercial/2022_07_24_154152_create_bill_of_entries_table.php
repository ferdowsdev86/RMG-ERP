<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillOfEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.bill_of_entries'))
        {
            Schema::create('mbmcomm.bill_of_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('import_master_id');
                $table->string('entry_no');
                $table->date('entry_date')->nullable();
                $table->string('bond')->nullable();
                $table->date('bond_date')->nullable();
                $table->date('trip_rcv_date')->nullable();
                $table->date('control_copy_rcv_date')->nullable();
                $table->date('control_bank_sub_date')->nullable();
                $table->double('duty_amount')->nullable();
                $table->string('hs_code')->nullable();
                $table->double('assesment_value')->nullable();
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
        Schema::dropIfExists('bill_of_entries');
    }
}
