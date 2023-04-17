<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElcAmendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.elc_amends'))
        {
            Schema::create('mbmcomm.elc_amends', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('elc_id');
                $table->integer('amend_no');
                $table->double('total_qty')->nullable();
                $table->double('total_value')->nullable();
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
        Schema::dropIfExists('elc_amends');
    }
}
