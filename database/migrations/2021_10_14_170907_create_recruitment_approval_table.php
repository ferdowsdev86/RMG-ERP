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
        Schema::create('recruitment_approval', function (Blueprint $table) {
            $table->id();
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
            $table->unique(['recruit_id', 'process_id', 'user_id']);
            $table->foreign('process_id')->references('id')->on('approval_process_details');
            $table->foreign('user_id')->references('id')->on('users');
        });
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
