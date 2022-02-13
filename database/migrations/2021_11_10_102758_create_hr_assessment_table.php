<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAssessmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('hr_assessment'))
        {
            Schema::create('hr_assessment', function (Blueprint $table) {
                $table->id();
                $table->string('associate_id', 15);
                $table->string('type', 15)->nullable();
                $table->string('start_month',15)->nullable();
                $table->string('end_month',15)->nullable();
                $table->string('type_category', 15)->nullable();
                $table->text('comment')->nullable();
                $table->string('result', 15);
                $table->text('final_comment')->nullable();
                $table->string('final_result', 15);
                $table->string('feedback_result',15)->nullable();
                $table->tinyInteger('status')->default('0');
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
                $table->timestamps();
                $table->unique(['associate_id', 'status']);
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
        Schema::dropIfExists('hr_assessment');
    }
}
