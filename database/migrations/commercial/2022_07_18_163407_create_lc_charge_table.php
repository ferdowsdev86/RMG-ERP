<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLcChargeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        if(!Schema::hasTable('mbmcomm.btb_child_pi'))
        {
            Schema::create('mbmcomm.lc_charge', function (Blueprint $table) {
                $table->id();
                $table->float("lc_open_charge")->default('0');
                $table->float("stamp_charge")->default('0');
                $table->float("credit_report_charge")->default('0');
                $table->float("vat_on_credit_report_charge")->default('0');
                $table->float("lc_clause_charge")->default('0');
                $table->float("dc_amendment_charge")->default('0');
                $table->float("minimum_charge")->default('0');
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
        Schema::dropIfExists('lc_charge');
    }
}
