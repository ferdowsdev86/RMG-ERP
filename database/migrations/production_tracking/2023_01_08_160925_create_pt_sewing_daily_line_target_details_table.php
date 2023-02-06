<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePtSewingDailyLineTargetDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pt_sewing_daily_line_target_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pt_daily_line_target_id');
            $table->unsignedBigInteger('stl_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('po_id');
            $table->unsignedBigInteger('clr_id');
            $table->integer('achieve_qty')->default(0);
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
        Schema::dropIfExists('pt_sewing_daily_line_target_details');
    }
}
