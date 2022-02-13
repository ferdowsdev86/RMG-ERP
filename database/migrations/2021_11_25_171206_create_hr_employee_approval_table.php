<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrEmployeeApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('hr_employee_approval'))
        {
            Schema::create('hr_employee_approval', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('as_id');
                $table->string('approval_name')->nullable();
                $table->text('description')->nullable();
                $table->nullableMorphs('subject', 'subject');
                $table->nullableMorphs('causer', 'causer');
                $table->unsignedBiginteger('process_id');
                $table->integer('position');
                $table->tinyInteger('status')->default('0');
                $table->tinyInteger('stage_status')->default('0');
                $table->string('permission', 100);
                $table->text('comment')->nullable();
                $table->timestamps();
                
                $table->foreign('process_id')->references('id')->on('approval_process_details');
                $table->unique(['subject_id', 'process_id', 'status']);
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
        Schema::dropIfExists('hr_employee_approval');
    }
}
