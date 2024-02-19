<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFdrInterestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.fdr_interest'))
        {
            Schema::create('pms.fdr_interest', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('fdr_id');
                $table->double('interest_rate');
                $table->double('interest_amount');
                $table->double('excise_duty')->default(0);
                $table->double('ait_rate')->default(0);
                $table->double('ait_amount')->default(0);
                $table->double('total_amount');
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
        Schema::dropIfExists('pms.fdr_interest');
    }
}
