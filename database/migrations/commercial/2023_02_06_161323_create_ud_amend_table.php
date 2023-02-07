<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUdAmendTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ud_amend'))
        {
            Schema::create('mbmcomm.ud_amend', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ud_master_id');
                $table->integer('amend_no');
                $table->json('summary');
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
        Schema::dropIfExists('ud_amend');
    }
}
