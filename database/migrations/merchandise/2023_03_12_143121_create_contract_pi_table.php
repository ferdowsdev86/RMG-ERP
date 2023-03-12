<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractPiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('contract_pi'))
        {
            Schema::create('contract_pi', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('lc_code');
                $table->date('lc_date')->nullable();
                $table->unsignedBigInteger('cm_sales_contract_id');
                $table->unsignedBigInteger('cm_sales_contract_amend_id');
                $table->double('contract_amend_value');
                $table->double('lc_value');
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('contract_pi');
    }
}
