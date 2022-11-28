<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBtAccJournalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_bt.bt_acc_journal'))
        {
        Schema::create('mbm_bt.bt_acc_journal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_recieve_id')->nullable();
            $table->date('date')->nullable();
            $table->string('head_code')->nullable();
            $table->string('cost_center')->nullable();
            $table->tinyInteger('debit')->comment('0=active,1=deactive');
            $table->tinyInteger('credit')->comment('0=active,1=deactive');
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
        Schema::dropIfExists('mbm_bt.bt_acc_journal');
    }
}
