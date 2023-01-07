<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStyleInfoSamplesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('style_info_samples', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('style_number');
            $table->string('original_style_name');
            $table->string('end_customer');
            $table->string('description');
            $table->text('fabric_description');
            $table->double('fabric_price');
            $table->string('mill');
            $table->string('fabric_coo');
            $table->string('market_place')->nullable();
            $table->decimal('sam');
            $table->double('cm');
            $table->double('min_value');
            $table->double('fob');
            $table->string('image');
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
        Schema::dropIfExists('style_info_samples');
    }
}
