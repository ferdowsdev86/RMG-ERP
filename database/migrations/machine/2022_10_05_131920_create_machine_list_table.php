<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMachineListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { if(!Schema::hasTable('mbm_ie.machine_list'))
        {
        Schema::create('mbm_ie.machine_list', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('unit_id');
            $table->unsignedBigInteger('machine_library_id');
            $table->string('legal_own')->nullable();
            $table->string('mfg_srl')->nullable();
            $table->string('pi_no')->nullable();
            $table->string('inv_no')->nullable();
            $table->string('year')->nullable();
            $table->date('purchased_date')->nullable();
            $table->date('implement_date')->nullable();
            $table->double('price')->nullable();
            $table->string('status')->nullable();
            $table->string('mbm_mc_code')->nullable();
            $table->string('loc_agnet')->nullable();
            $table->integer('warranty_m')->nullable();
            $table->date('w_exp_dt')->nullable();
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
        Schema::dropIfExists('machine_list');
    }
}
