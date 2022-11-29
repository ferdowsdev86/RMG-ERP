<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillReceiveHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_bt.bill_receive_history'))
        {
        Schema::create('mbm_bt.bill_receive_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_recieve_id')->nullable();
            $table->tinyInteger('receive_status')->comment('0=initial,1=aduit completed,2=finace completed,3=both complete');
            $table->string('comment')->nullable();
            $table->tinyInteger('status')->comment('0=pending both,1=complete,2=pending audit,3=pending finace,4=cancel aduit,5=cancel finace');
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
        Schema::dropIfExists('mbm_bt.bill_receive_history');
    }
}
