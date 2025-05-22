<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationBreakdownMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_ie.operation_breakdown_master', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hr_unit_id');
            $table->unsignedInteger('buyer_id');
            $table->unsignedInteger('style_id');
            $table->unsignedInteger('line_id');
            $table->double('efficiency');
            $table->double('planed_working_hour');
            $table->double('target_hndrd_eff_ten_hrs');
            $table->double('target_given_eff_ten_hrs');
            $table->double('target_given_eff_one_hrs');
            $table->integer('no_of_operator');
            $table->integer('total_manpower');
            $table->double('machine_smv')->nullable();
            $table->double('manual_smv')->nullable();
            $table->double('total_smv');
            $table->integer('planed_Target')->nullable();
            $table->double('pitch_time');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unique(['hr_unit_id', 'style_id', 'line_id'], 'unique_usl');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbm_ie.operation_breakdown_master');
    }
}
