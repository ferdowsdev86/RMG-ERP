<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCmBankAdviceChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cm_bank_advice_child'))
        {
            Schema::create('mbmcomm.cm_bank_advice_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cm_bank_advice_master_id');
                $table->unsignedBigInteger('payment_planning_child_id');
                $table->unsignedBigInteger('file_id');
                $table->unsignedBigInteger('bank_id');
                $table->unsignedBigInteger('export_master_id');
                $table->float('invoice_value');
                $table->float('rim_value');
                $table->float('fc_amount')->nullable();
                $table->float('cd_amount')->nullable();
                $table->float('tax_at_source')->nullable();
                $table->float('rmg_fund')->nullable();
                $table->float('fcc_charge')->nullable();
                $table->float('dad_amount')->nullable();
                $table->float('rate')->nullable();
                $table->date('rdt')->nullable();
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
        Schema::dropIfExists('cm_bank_advice_child');
    }
}
