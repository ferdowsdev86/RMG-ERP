<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubContractWashesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.sub_contract_washes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->date('date')->index();
            $table->unsignedInteger('wash_unit_id')->index();
            $table->unsignedBigInteger('scf_id')->comment("Sub Contract Factories ID");
            $table->foreign('scf_id')->references('id')->on('mbm_production.sub_contract_factories');
            $table->tinyInteger('type')->comment("1=Send,2=Receive");
            $table->integer('total_qty');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_production.sub_contract_washes');
    }
}
