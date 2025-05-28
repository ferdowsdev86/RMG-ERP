<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLineLayoutMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_ie.line_layout_master', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('obm_id')->unique()->comment('operation breakdown master id');
            $table->foreign('obm_id')->references('id')->on('mbm_ie.operation_breakdown_master')->onDelete('restrict');
            $table->double('total_machine');
            $table->double('total_employee')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_ie.line_layout_master');
    }
}
