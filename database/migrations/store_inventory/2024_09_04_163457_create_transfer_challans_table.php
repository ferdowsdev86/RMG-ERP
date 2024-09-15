<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransferChallansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.transfer_challans', function (Blueprint $table) {
            $table->id();
            $table->integer('from_unit_id');
            $table->integer('to_unit_id');
            $table->string('challan_no')->unique();
            $table->dateTime('challan_date');
            $table->string('licence_no')->nullable();
            $table->string('transport_name')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('contact')->nullable();
            $table->string('vehicle_no')->nullable();
            $table->integer('total_rolls');
            $table->double('total_roll_qty');
            $table->integer('gi_id');
            $table->foreign('gi_id')->references('id')->on('mbm_store_inventory.gate_in')->onDelete('restrict');
            $table->string('remarks')->nullable();
            $table->tinyInteger('type')->comment("1=Clean All Data,2=Keep Existing Data");
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('mbm_store_inventory.transfer_challans');
    }
}
