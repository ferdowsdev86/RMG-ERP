<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrBillTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_transport.tr_bill_types'))
        {
            Schema::create('mbm_transport.tr_bill_types', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->integer('coa_id');
                $table->tinyInteger('status')->default(1)->comment("0=Inactive,1=Active");
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('tr_bill_types');
    }
}
