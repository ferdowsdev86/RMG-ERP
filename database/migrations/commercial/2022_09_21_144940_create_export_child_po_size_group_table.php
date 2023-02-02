<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportChildPoSizeGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.export_child_po_size_group'))
        {
            Schema::create('mbmcomm.export_child_po_size_group', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('export_master_id')->nullable();
                $table->unsignedBigInteger('po_id')->nullable();
                $table->unsignedBigInteger('export_child_po_id')->nullable();
                $table->unsignedBigInteger('mr_product_size_id')->nullable();
                $table->string('group_name');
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
        Schema::dropIfExists('export_child_po_size_group');
    }
}
