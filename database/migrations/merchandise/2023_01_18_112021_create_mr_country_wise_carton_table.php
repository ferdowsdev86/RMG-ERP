<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrCountryWiseCartonTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mr_country_wise_carton', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('carton_group_id');
            $table->unsignedBigInteger('carton_type_id');
            $table->string('pc_nine');
           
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
        Schema::dropIfExists('mr_country_wise_carton');
    }
}
