<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignRequisitionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.assign_requisition'))
        {
            Schema::create('pms.assign_requisition', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('assign_by');
                $table->unsignedBigInteger('requisition_id');
                $table->unsignedBigInteger('product_id');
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
        Schema::dropIfExists('pms.assign_requisition');
    }
}
