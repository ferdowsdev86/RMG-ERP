<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerCountryWiseAgeingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.buyer_country_wise_agein'))
        {
            Schema::create('mbmcomm.buyer_country_wise_ageing', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('buyer_id');
                $table->unsignedBigInteger('country_id');
                $table->unsignedBigInteger('ship_mode_id');
                $table->integer('ageing');
                $table->date('from_date');
                $table->date('to_date')->nullable();
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->unique(['buyer_id','country_id','ship_mode_id','from_date'],'bcs_date');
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
        Schema::dropIfExists('mbmcomm.buyer_country_wise_ageing');
    }
}
