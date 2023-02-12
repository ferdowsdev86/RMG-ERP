<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcessEfficiencyPointTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.process_efficiency_point'))
        {
        Schema::create('mbm_ie.process_efficiency_point', function (Blueprint $table) {
            $table->id();
            $table->integer('operation_type')->nullable();
            $table->integer('perform_marks_to')->nullable();
            $table->integer('perform_marks_from')->nullable();
            $table->integer('point')->nullable();
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('mbm_ie.process_efficiency_point');
    }
}
