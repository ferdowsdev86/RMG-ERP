<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationAverageScoreTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.operation_average_score'))
        {
        Schema::create('mbm_ie.operation_average_score', function (Blueprint $table) {
            $table->id();
            $table->integer('operation_type')->nullable();
            $table->float('to_avg')->nullable();
            $table->float('from_avg')->nullable();
            $table->integer('score')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('mbm_ie.operation_average_score');
    }
}
