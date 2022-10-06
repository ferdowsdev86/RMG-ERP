<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSkillMatrixMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.skill_matrix_master'))
        {
        Schema::create('mbm_ie.skill_matrix_master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('temporary_id');
            $table->string('average_efficiency')->nullable();
            $table->string('noom')->comment('Number of operation machine')->nullable();
            $table->string('noop')->comment('Number of operation process ')->nullable();
            $table->string('line_no')->nullable();
            $table->date('last_update_date')->nullable();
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
        Schema::dropIfExists('skill_matrix_master');
    }
}
