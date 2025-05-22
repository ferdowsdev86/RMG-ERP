<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationBreakdownChildTable extends Migration
{

    public function up()
    {
        Schema::create('mbm_ie.operation_breakdown_child', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('obm_id')->comment('operation breakdown master id');
            $table->unsignedBigInteger('operation_id');
            $table->unsignedBigInteger('mc_id');
            $table->double('smv');
            $table->double('tgt_per_hr');
            $table->double('tml');
            $table->double('aml');
            $table->double('op')->nullable();
            $table->double('hp')->nullable();
            $table->string('pressure_foots')->nullable();
            $table->string('folder')->nullable();
            $table->string('attachemnt_gauge')->nullable();
            $table->string('remarks')->nullable();
            $table->foreign('obm_id')->references('id')->on('mbm_ie.operation_breakdown_master')->onDelete('cascade');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbm_ie.operation_breakdown_child');
    }
}
