<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStyleInformationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('style_informations', function (Blueprint $table) {
            $table->id();
            $table->string('byr',10)->nullable();
            $table->string('byr_style',400)->nullable();
            $table->string('stl_dsc',400)->nullable();
            $table->string('sess',50)->nullable();
            $table->string('product_id',10)->nullable();
            $table->string('auto_code',10)->nullable();
            $table->string('cnfrm',10)->nullable();
            $table->string('closed',10)->nullable();
            $table->string('userid',10)->nullable();
            $table->date('inputdt',10);
            $table->integer('smv');
            $table->integer('cm');
            $table->integer('wsh');
            $table->string('final')->nullable();
            $table->integer('erp_id');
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
        Schema::dropIfExists('style_informations');
    }
}
