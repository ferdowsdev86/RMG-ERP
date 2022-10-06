<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillMatrixDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {


        if(!Schema::hasTable('mbm_ie.skill_matrix_details'))
        {
        Schema::create('mbm_ie.skill_matrix_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_id');
            $table->string('machine_type')->nullable();
            $table->string('operation')->nullable();
            $table->string('assemble')->nullable();
            $table->string('cycle1')->nullable();
            $table->string('cycle2')->nullable();
            $table->string('cycle3')->nullable();
            $table->string('cycle4')->nullable();
            $table->string('cycle5')->nullable();
            $table->string('average_cycle')->nullable();
            $table->string('efficiency_level')->nullable();
            $table->string('earn_point')->nullable();
            $table->longText('remarks')->nullable();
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
        Schema::dropIfExists('skill_matrix_details');
    }
}
