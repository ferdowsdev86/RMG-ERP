<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('recruitment_approval'))
        {
            Schema::create('recruitment_approval', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('recruit_id');
                $table->unsignedBiginteger('process_id');
                $table->unsignedBiginteger('user_id');
                $table->integer('salary')->nullable();
                $table->text('comment')->nullable();
                $table->integer('position');
                $table->tinyInteger('status')->default('0');
                $table->tinyInteger('stage_status')->default('0');
                $table->string('permission', 100);
                $table->timestamps();
                
                $table->foreign('process_id')->references('id')->on('approval_process_details');
                $table->foreign('user_id')->references('id')->on('users');
                $table->unique(['recruit_id', 'process_id', 'status']);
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
        Schema::dropIfExists('recruitment_approval');
    }
}
