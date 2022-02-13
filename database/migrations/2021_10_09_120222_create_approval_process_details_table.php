<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApprovalProcessDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('approval_process_details'))
        {
            Schema::create('approval_process_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBiginteger('approval_id');
                $table->string('label_name', 25);
                $table->integer('serial');
                $table->tinyInteger('status')->default('1');
                // $table->tinyInteger('flag');
                $table->string('access_emp_type')->nullable();
                $table->string('approval_emp_type')->nullable();
                $table->integer('min_designation')->nullable();
                $table->integer('max_designation')->nullable();
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
                $table->string('permission', 100);
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['approval_id', 'label_name']);
                $table->foreign('approval_id')->references('id')->on('approval_process');
            });
        };
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('approval_process_details');
    }
}
