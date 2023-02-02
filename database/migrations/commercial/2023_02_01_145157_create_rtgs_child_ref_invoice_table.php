<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRtgsChildRefInvoiceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.rtgs_child_ref_invoice'))
        {
            Schema::create('mbmcomm.rtgs_child_ref_invoice', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('rtgs_master_id');
                $table->unsignedBigInteger('rtgs_child_ref_id');
                $table->unsignedBigInteger('export_master_id');
                $table->unsignedBigInteger('amount');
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
        Schema::dropIfExists('rtgs_child_ref_invoice');
    }
}
