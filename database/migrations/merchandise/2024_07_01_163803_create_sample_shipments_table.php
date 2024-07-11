<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSampleShipmentsTable extends Migration
{

    public function up()
    {
        if(!Schema::hasTable('sample_shipments'))
        {
            Schema::create('sample_shipments', function (Blueprint $table) {
                $table->id();
                $table->string('ss_no')->unique()->comment("SS=Smaple Shipment");
                $table->unsignedInteger('unit_id')->index();
                $table->unsignedInteger('buyer_id')->index();
                $table->date('sample_date');
                $table->double('total_qty');
                $table->double('total_fob');
                $table->double('total_value');
                $table->unsignedInteger('created_by');
                $table->unsignedInteger('updated_by')->nullable();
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
        Schema::dropIfExists('sample_shipments');
    }
}
