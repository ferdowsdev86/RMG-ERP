<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillReceiveTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_bt.bill_receive'))
        {
        Schema::create('mbm_bt.bill_receive', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->nullable();
            $table->string('bill_receive_type')->nullable();
            $table->float('amount')->nullable();
            $table->string('file_path')->nullable();
            $table->tinyInteger('status')->comment('1=approve,2=reject');
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('mbm_bt.bill_receive');
    }
}
