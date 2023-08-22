<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirStationaryRcvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_stationary_rcv', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hr_unit_id');
            $table->string('challan_no')->unique();
            $table->string('item_name');
            $table->string('uom')->nullable();
            $table->unsignedInteger('quantity');
            $table->string('value')->nullable();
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
        Schema::dropIfExists('st_dir_stationary_rcv');
    }
}
