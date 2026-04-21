<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempLaysheetRollsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.temp_laysheet_rolls'))
        {
            Schema::create('mbm_production.temp_laysheet_rolls', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ls_id');
                $table->unsignedBigInteger('roll_no');
                $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('mbm_production.temp_laysheet_rolls');
    }
}
