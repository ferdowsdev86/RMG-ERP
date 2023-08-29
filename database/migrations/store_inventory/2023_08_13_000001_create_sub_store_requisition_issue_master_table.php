<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubStoreRequisitionIssueMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_store_requisition_issue_master', function (Blueprint $table) {
            $table->id();
            $table->date('req_date');
            $table->unsignedTinyInteger('unit_id');
            $table->unsignedTinyInteger('opr_id');
            $table->unsignedInteger('line_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('prod_qty');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sub_store_requisition_issue_master');
    }
}
