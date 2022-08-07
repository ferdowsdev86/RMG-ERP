<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplianceMasterModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('compliance_master_models'))
        {
        Schema::create('compliance_master_models', function (Blueprint $table) {
            $table->id();
            $table->string('unit',191)->nullable();
            $table->integer('item_id');
            $table->string('renewal_date');
            $table->string('expiry_date');
            $table->string('file');
            $table->string('extension');
            $table->integer('status')->default(1);
            $table->string('remarks',191)->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('compliance_master_models');
    }
}
