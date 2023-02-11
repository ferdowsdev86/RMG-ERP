<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGradePointSalaryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.grade_point_salary'))
        {
        Schema::create('mbm_ie.grade_point_salary', function (Blueprint $table) {
            $table->id();
            $table->integer('point_range')->nullable();
            $table->string('grade')->nullable();
            $table->integer('grade_point')->nullable();
            $table->integer('salary_range')->nullable();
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
        Schema::dropIfExists('mbm_ie.grade_point_salary');
    }
}
