<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmCashIncentiveChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cm_cash_incentive_child'))
        {
            Schema::create('mbmcomm.cm_cash_incentive_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cash_incentive_master_id');
                $table->unsignedBigInteger('export_master_id');
                $table->double('rim_value');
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
        Schema::dropIfExists('cash_incentive_child');
    }
}
