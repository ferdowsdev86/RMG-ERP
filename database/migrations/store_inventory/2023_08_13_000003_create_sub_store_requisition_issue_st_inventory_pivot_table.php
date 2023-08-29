<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubStoreRequisitionIssueStInventoryPivotTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_store_requisition_issue_st_inventory_pivot', function (Blueprint $table) {
            $table->unsignedBigInteger('sub_store_requisition_issue_detail_id');
            $table->unsignedInteger('st_inventory_id');
            $table->double('iss_qty', 10, 5);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sub_store_requisition_issue_st_inventory_pivot');
    }
}
