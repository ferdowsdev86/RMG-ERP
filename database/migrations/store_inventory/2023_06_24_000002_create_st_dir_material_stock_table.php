<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirMaterialStockTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_material_stocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('mcat_id')->nullable();
            $table->unsignedInteger('hr_unit_id');
            $table->unsignedInteger('mr_buyer_id');
            $table->unsignedInteger('mr_item_id');
            $table->string('art_name');
            $table->string('mr_style_no')->nullable();
            $table->string('clr_name')->nullable();
            $table->string('mr_order_no')->nullable();
            $table->string('mr_po_no')->nullable();
            $table->string('size')->nullable();
            $table->unsignedInteger('stock_qty');
            $table->string('uom');
            $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('st_dir_material_stocks');
    }
}
