<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubStoreRequisitionIssueDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_store_requisition_issue_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_id');
            $table->unsignedInteger('mr_order_bom_costing_booking_id');
            $table->unsignedBigInteger('item_id');
            $table->double('unit_consumption', 10, 5);
            $table->double('req_qty', 10, 5);
            $table->double('total_iss_qty', 10, 5);
            $table->double('pi_unit_price', 10, 5);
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
        Schema::dropIfExists('sub_store_requisition_issue_details');
    }
}
