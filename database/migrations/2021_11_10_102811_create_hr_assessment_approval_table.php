<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAssessmentApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('hr_assessment_approval'))
        {
            Schema::create('hr_assessment_approval', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('assessment_id');
                $table->unsignedBiginteger('process_id');
                $table->unsignedBiginteger('user_id');
                $table->string('training',100)->nullable();
                $table->string('result',15)->nullable();
                $table->string('feedback_result',15)->nullable();
                $table->text('comment')->nullable();
                $table->integer('position');
                $table->tinyInteger('status')->default('0');
                $table->tinyInteger('stage_status')->default('0');
                $table->string('permission', 100);
                $table->timestamps();
                
                $table->foreign('process_id')->references('id')->on('approval_process_details');
                $table->foreign('user_id')->references('id')->on('users');
                $table->unique(['assessment_id', 'process_id', 'status']);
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
        Schema::dropIfExists('hr_assessment_approval');
    }
}
