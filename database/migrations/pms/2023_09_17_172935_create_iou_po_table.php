<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIouPoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.iou_po'))
        {
            Schema::create('pms.iou_po', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('iou_id')->nullable();
                $table->unsignedBigInteger('po_id')->nullable();
                $table->double('qty');
                $table->double('amount');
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
        Schema::dropIfExists('iou_po');
    }
}
