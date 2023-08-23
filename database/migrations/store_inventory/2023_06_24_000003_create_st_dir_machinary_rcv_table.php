<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStDirMachinaryRcvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('st_dir_machinary_rcv', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('hr_unit_id');
            $table->string('challan_no')->unique();
            $table->enum('category', ['niddle', 'electric', 'maintanance']);
            $table->varchar('item_name');
            $table->varchar('item_description')->nullable();
            $table->varchar('model')->nullable();
            $table->varchar('type')->nullable();
            $table->varchar('uom')->nullable();
            $table->unsignedInteger('quantity');
            $table->varchar('value');
            $table->json('additionals')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('st_dir_machinary_rcv');
    }
}
