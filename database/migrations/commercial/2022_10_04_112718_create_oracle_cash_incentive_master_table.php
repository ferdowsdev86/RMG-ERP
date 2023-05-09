<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOracleCashIncentiveMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.oracle_cash_incentive_master'))
        {
            Schema::create('mbmcomm.oracle_cash_incentive_master', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->unsignedBigInteger('file_id');
                $table->unsignedBigInteger('unit_id');
                $table->string('bank');
                $table->string('sales_contracts');
                $table->unsignedBigInteger('buyer_id');
                $table->enum('incentive_type',['1','4'])->comment("1% and 4% Incentive");
                $table->double('total_rim_value');
                $table->double('total_incentive_value');
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('cash_incentive_master');
    }
}
