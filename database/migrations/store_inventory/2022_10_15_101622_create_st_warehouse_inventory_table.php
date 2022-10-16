<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStWarehouseInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_store_inventory.st_warehouse_inventory'))
        {
        Schema::create('mbm_store_inventory.st_warehouse_inventory', function (Blueprint $table) {
            $table->id();
            $table->string('challan_no')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('style_no')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('item')->nullable();
            $table->Integer('qty')->nullable();
            $table->string('uom')->nullable();
            $table->string('warehouse_name')->nullable();
            $table->string('bin_on')->nullable();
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
        Schema::dropIfExists('st_warehouse_inventory');
    }
}
