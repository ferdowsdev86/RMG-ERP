<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrElProcessApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_el_process_approval', function (Blueprint $table) {
            $table->id();
            $table->integer('el_process_id');
            $table->unsignedBiginteger('process_id');
            $table->unsignedBiginteger('user_id');
            $table->text('comment')->nullable();
            $table->integer('position');
            $table->tinyInteger('status')->default('0');
            $table->tinyInteger('stage_status')->default('0');
            $table->string('permission', 100);
            $table->timestamps();
            
            $table->foreign('process_id')->references('id')->on('approval_process_details');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unique(['el_process_id', 'process_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hr_el_process_approval');
    }
}
