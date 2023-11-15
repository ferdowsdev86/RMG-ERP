<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrShadeShrinkageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.pr_shade_shrinkage'))
        {
        Schema::create('mbm_production.pr_shade_shrinkage', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('po_id');
            $table->unsignedBigInteger('clr_id');
            $table->string('shade')->nullable();
            $table->string('shrinkage')->nullable();
            $table->string('cutable_width')->nullable();
            $table->integer('total_roll')->nullable();
            $table->double('total_yds')->nullable();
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
        Schema::dropIfExists('mbm_production.pr_shade_shrinkage');
    }
}
