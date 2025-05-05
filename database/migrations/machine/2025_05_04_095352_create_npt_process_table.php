<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNptProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.npt_process'))
        {
            Schema::create('mbm_ie.npt_process', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('unit_id')->comment('HR Unit ID');
                $table->unsignedBigInteger('npl_id')->comment('NPT Process Library ID');
                $table->unsignedBigInteger('line_id')->comment('HR Line ID');
                $table->unsignedBigInteger('machine_id')->nullable()->comment('PMS Product ID');
                $table->string('machine_code',50)->nullable()->comment('PMS Asset Code');
                $table->string('employee_id',50)->nullable()->comment('Machine Employee ID');
                $table->text('remarks')->nullable();
                $table->dateTime('start_at')->comment("NPT Process Start Time");
                $table->string('electrician_employee_id',50)->nullable()->comment('Electrician Employee ID');
                $table->dateTime('arriving_at')->nullable()->comment('Electrician Arriving Time');
                $table->dateTime('end_at')->nullable()->comment('NPT Process End Time');
                $table->tinyInteger('status')->default(0)->comment('NPT Process Status 1=Pending, 2=In Progress, 3=Completed');
                $table->dateTime('elc_head_mail_send_at')->nullable()->comment('Electrician Head Mail Send Time');
                $table->dateTime('factory_head_mail_send_at')->nullable()->comment('Factory Head Mail Send Time');
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('mbm_ie.npt_process');
    }
}
