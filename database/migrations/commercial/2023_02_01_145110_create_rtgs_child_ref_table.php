<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRtgsChildRefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.rtgs_child_ref'))
        {
            Schema::create('mbmcomm.rtgs_child_ref', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('rtgs_master_id');
                $table->string('swift_ref',50);
                $table->double('total_amount',8,2)->default(0);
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
        Schema::dropIfExists('rtgs_child_ref');
    }
}
