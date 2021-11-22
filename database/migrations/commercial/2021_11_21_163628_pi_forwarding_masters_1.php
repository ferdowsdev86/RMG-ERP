<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PiForwardingMasters1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { 
        if(!Schema::hasTable('mbmcomm.pi_forwarding_master_1'))
        {
            Schema::create('mbmcomm.pi_forwarding_master_1', function (Blueprint $table) {
                $table->id();
                $table->string('ref_no');
                $table->string('file_id');
                $table->string('supplier_sup_id');
                $table->string('payment_type_id');
                $table->string('lc_status');
                $table->string('cm_inco_term_id');
                $table->string('lc_amount');
                $table->string('lc_currency');
                $table->string('remarks');
                $table->string('insurance_no');
                $table->string('cover_date');
                $table->string('lca_no');
                $table->timestamps();
            });
        }//
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
