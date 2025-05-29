<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLineLayoutMachinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_ie.line_layout_machines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('llm_id')->comment('Line Layout Master ID');
            $table->foreign('llm_id')->references('id')->on('mbm_ie.line_layout_master')->onDelete('cascade');
            $table->unsignedBigInteger('mc_id')->comment("Machine Library ID");
            $table->string('associate_id')->nullable()->comment("Employee Associate ID");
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
        Schema::dropIfExists('mbm_ie.line_layout_machines');
    }
}
