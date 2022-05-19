<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrPoFileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mr_po_file', function (Blueprint $table) {
            $table->id();
            $table->unsignedBiginteger('po_id');
            $table->string('file', 200);
            $table->string('name', 50)->nullable();
            $table->timestamps();
            
            $table->foreign('po_id')->references('po_id')->on('mr_purchase_order');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mr_po_file');
    }
}
