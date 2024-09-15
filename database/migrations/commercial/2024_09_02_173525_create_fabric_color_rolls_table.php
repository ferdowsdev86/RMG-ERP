<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFabricColorRollsTable extends Migration
{

    public function up()
    {
        Schema::create('mbmcomm.fabric_color_rolls', function (Blueprint $table) {
            $table->id();
            $table->integer('import_master_id');
            $table->foreign('import_master_id')->references('id')->on('mbmcomm.import_master')->onDelete('restrict');
            $table->unsignedBigInteger('fc_id')->comment("Fabric Color ID");
            $table->foreign('fc_id')->references('id')->on('mbmcomm.fabric_colors')->onDelete('cascade');
            $table->string('sup_roll_no')->nullable();
            $table->double('cutable_width')->nullable();
            $table->double('inv_width')->nullable();
            $table->double('inv_yds')->nullable();
            $table->double('inv_mtr')->nullable();
            $table->string('lot_no')->nullable();
            $table->unique(['import_master_id','fc_id','sup_roll_no'],'imp_fc_roll');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('mbmcomm.fabric_color_rolls');
    }
}
