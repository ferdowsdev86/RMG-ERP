<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirMaterialRcvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_material_rcv', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('mcat_id');
            $table->string('challan_no')->unique();
            $table->unsignedInteger('hr_unit_id');
            $table->integer('mr_buyer_id');
            $table->string('mr_supplier_id')->nullable();
            $table->string('cm_file_id')->nullable();
            $table->string('mr_item_id');
            $table->string('mr_item_description')->nullable();
            $table->string('art_name')->nullable();
            $table->string('mr_style_no');
            $table->string('clr_name')->nullable();
            $table->string('mr_order_no')->nullable();
            $table->string('mr_po_no')->nullable();
            $table->string('width')->nullable();
            $table->string('size')->nullable();
            $table->string('uom');
            $table->string('quantity');
            $table->string('unit_price');
            $table->string('value');
            $table->string('remarks')->nullable();
            $table->json('additionals')->nullable();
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
        Schema::dropIfExists('st_dir_material_rcv');
    }
}
