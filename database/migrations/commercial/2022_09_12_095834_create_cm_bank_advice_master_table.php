<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmBankAdviceMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cm_bank_advice_master'))
        {
            Schema::create('mbmcomm.cm_bank_advice_master', function (Blueprint $table) {
                $table->id();
                $table->string('tracking_code');
                $table->unsignedBigInteger('payment_planning_master_id');
                $table->string('bank_bill_no');
                $table->float('rate')->nullable();
                $table->float('fc_percentage')->nullable();
                $table->float('cd_percentage')->nullable();
                $table->float('tax_rate')->nullable();
                $table->float('rmg_percentage')->nullable();
                $table->date('bill_date');
                $table->float('total_invoice_value');
                $table->float('total_rim_value');
                $table->float('total_fc_amount')->nullable();
                $table->float('total_cd_amount')->nullable();
                $table->float('total_tax_at_source')->nullable();
                $table->float('total_rmg_fund')->nullable();
                $table->float('total_fcc_charge')->nullable();
                $table->float('total_dad_amount');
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
        Schema::dropIfExists('cm_bank_advice_master');
    }
}
