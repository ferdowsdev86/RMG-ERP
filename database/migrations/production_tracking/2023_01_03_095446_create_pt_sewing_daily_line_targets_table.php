<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePtSewingDailyLineTargetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pt_sewing_daily_line_targets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hr_unit_id');
            $table->unsignedBigInteger('hr_floor_id');
            $table->unsignedBigInteger('hr_line_id');
            $table->date('production_date');
            $table->integer('hour')->default(0);
            $table->integer('target_qty')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('pt_sewing_daily_line_targets');
    }
}
