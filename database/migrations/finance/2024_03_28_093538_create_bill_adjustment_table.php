<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillAdjustmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.bill_adjustment'))
        {
            Schema::create('pms.bill_adjustment', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->double('total_bill_amount');
                $table->double('total_iou_amount');
                $table->double('total_receivable_amount')->nullable();
                $table->double('total_payable_amount')->nullable();
                $table->tinyInteger('type')->comment("1=Auto,2=Manual");
                $table->text('remarks')->nullable();
                $table->json('bills');
                $table->json('iou');
                $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('bill_adjustment');
    }
}
