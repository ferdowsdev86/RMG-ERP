<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWashSampleMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.wash_sample_master'))
        {
            Schema::create('mbm_production.wash_sample_master', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('unit_id');
                $table->string('code')->index()->nullable();
                $table->double('total_sample_qty')->index();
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
        Schema::dropIfExists('mbm_production.wash_sample_master');
    }
}
