<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_transport.tr_vehicles'))
        {
            Schema::create('mbm_transport.tr_vehicles', function (Blueprint $table) {
                $table->id();
                $table->string('vehicle_no')->unique();
                $table->string('driver_name')->nullable();
                $table->string('driver_mobile_no')->nullable();
                $table->integer('supplier_id');
                $table->integer('payable_account_id');
                $table->tinyInteger('type')->default(1)->comment("1=Own,2=Rent");
                $table->tinyInteger('status')->default(1)->comment("0=Inactive,1=Active");
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('tr_vehicles');
    }
}
