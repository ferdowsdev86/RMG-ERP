<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStRequisitionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_store_inventory.st_requisition'))
        {
        Schema::create('mbm_store_inventory.st_requisition', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('po_id');
                $table->string('requisition_no')->nullable();
                $table->date('requisition_date')->nullable();
                $table->text('remarks')->nullable();
                $table->tinyInteger('status');
                $table->tinyInteger('delivery_status');
                $table->unsignedBigInteger('approve_by')->nullable();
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
        Schema::dropIfExists('mbm_store_inventory.st_requisition');
    }
}
