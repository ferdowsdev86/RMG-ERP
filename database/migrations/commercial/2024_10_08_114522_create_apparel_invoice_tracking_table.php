<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApparelInvoiceTrackingTable extends Migration
{
    public function up()
    {
        Schema::create('mbmcomm.apparel_invoice_tracking', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->date('submission_date');
            $table->double('total_value');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mbmcomm.apparel_invoice_tracking');
    }
}
