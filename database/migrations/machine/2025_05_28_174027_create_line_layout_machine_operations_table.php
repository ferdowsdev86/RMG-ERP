<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLineLayoutMachineOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_ie.line_layout_machine_operations', function (Blueprint $table) {
            $table->id();
           $table->unsignedBigInteger('llm_id')->comment('Line Layout Master ID');
            $table->foreign('llm_id')->references('id')->on('mbm_ie.line_layout_master')->onDelete('cascade');
            $table->unsignedBigInteger('llmc_id')->comment('Line Layout Machine ID');
            $table->foreign('llmc_id')->references('id')->on('mbm_ie.line_layout_machines')->onDelete('cascade');
            $table->unsignedBigInteger('obc_id');
            $table->foreign('obc_id')->references('id')->on('mbm_ie.operation_breakdown_child')->onDelete('restrict');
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
        Schema::dropIfExists('mbm_ie.line_layout_machine_operations');
    }
}
