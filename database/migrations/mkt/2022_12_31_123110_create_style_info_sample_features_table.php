<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStyleInfoSampleFeaturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('style_info_sample_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('style_info_sample_id');
            $table->string('features');
            $table->timestamps();
            $table->foreign('style_info_sample_id')->references('id')->on('style_info_samples')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('style_info_sample_features');
    }
}
