<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrBookingFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mr_booking_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bm_id')->comment('Booking Master ID');
            $table->unsignedBigInteger('b_id')->comment('Booking ID');
            $table->string('file');
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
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
        Schema::dropIfExists('mr_booking_files');
    }
}
