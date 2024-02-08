<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectricMetersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_bt.electric_meters'))
        {
            Schema::create('mbm_bt.electric_meters', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('hr_unit_id');
                $table->string('meter_no')->unique();
                $table->string('location');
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
        Schema::dropIfExists('electric_meters');
    }
}
