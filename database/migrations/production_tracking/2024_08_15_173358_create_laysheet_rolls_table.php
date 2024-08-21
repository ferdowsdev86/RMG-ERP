<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaysheetRollsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.laysheet_rolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ls_id')->comment("Laysheet ID");
            $table->foreign('ls_id')->references('id')->on('mbm_production.laysheet')->onDelete('cascade');
            $table->unsignedBigInteger('roll_no')->comment("Inspection Fabric Roll No");
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('order_code',100)->nullable();
            $table->string('shrinkage_group')->nullable();
            $table->string('shade')->nullable();
            $table->double('qty');
            $table->integer('lay');
            $table->double('used_qty');
            $table->double('remaining_qty');
            $table->double('short_qty');
            $table->string('remarks');
            $table->unique(['ls_id','roll_no']);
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
        Schema::dropIfExists('mbm_production.laysheet_rolls');
    }
}
