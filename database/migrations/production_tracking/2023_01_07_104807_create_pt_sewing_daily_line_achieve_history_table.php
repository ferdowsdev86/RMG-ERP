<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePtSewingDailyLineAchieveHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pt_daily_line_achieve_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pt_daily_line_target_id');
            $table->integer('achievement_qty');
            $table->timestamp('created_time');
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('pt_daily_line_achieve_history');
    }
}
