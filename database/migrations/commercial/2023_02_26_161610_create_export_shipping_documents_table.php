<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportShippingDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.export_shipping_documents'))
        {
        Schema::create('mbmcomm.export_shipping_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('export_forwarder_id');
            $table->string('code')->unique()->nullable();
            $table->string('documents_heading')->nullable();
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
        Schema::dropIfExists('mbmcomm.export_shipping_documents');
    }
}
