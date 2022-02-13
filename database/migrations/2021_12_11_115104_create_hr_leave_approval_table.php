<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrLeaveApprovalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('hr_leave_approval'))
        {
            Schema::create('hr_leave_approval', function (Blueprint $table) {
                $table->id();
                $table->integer('as_id');
                $table->string('laid',50);
                $table->integer('user_to');
                $table->integer('user_from');
                $table->string('type', 10);
                $table->date('start_date');
                $table->date('end_date');
                $table->text('comment')->nullable();
                $table->json('properties')->nullable();
                $table->tinyInteger('status')->default('0');
                $table->timestamps();
                $table->unique(['laid', 'user_to', 'user_from']);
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
        Schema::dropIfExists('hr_leave_approval');
    }
}
