<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIouTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.iou'))
        {
            Schema::create('pms.iou', function (Blueprint $table) {
                $table->id();
                $table->string('iou_code',100)->unique();
                $table->double('total_amount');
                $table->double('total_rcvd_amount')->default('0');
                $table->date('iou_date');
                $table->text('remarks')->nullable();
                $table->enum('status',['0','1'])->comment("0=No,1=Sent");
                $table->enum('approval_status',['0','1','2'])->comment("0=Not Approved,1=Approved,2=Rejected");
                $table->date('approved_date')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->unsignedBigInteger('employee_id')->nullable();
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
        Schema::dropIfExists('table_iou');
    }
}
