<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('sub_contracts'))
        {
            Schema::create('sub_contracts', function (Blueprint $table) {
                $table->id();
                $table->string('contract_no')->unique();
                $table->unsignedInteger('unit_id');
                $table->unsignedInteger('supplier_id')->nullable();
                $table->json('lines')->nullable();
                $table->date('contract_date');
                $table->date('expiry_date')->nullable();
                $table->tinyInteger('type')->comment("1=Official,2=Unofficial Sub Contracts");
                $table->double('total_qty');
                $table->double('total_cm');
                $table->double('total_value');
                $table->unsignedInteger('created_by');
                $table->unsignedInteger('updated_by')->nullable();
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
        Schema::dropIfExists('sub_contracts');
    }
}
