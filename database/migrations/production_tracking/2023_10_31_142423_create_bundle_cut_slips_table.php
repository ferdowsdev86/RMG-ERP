<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBundleCutSlipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.bundle_cut_slips', function (Blueprint $table) {
            $table->id();
            $table->string('barcode')->unique();
            $table->unsignedInteger("bcm_id")->comment('Bundle Cut Master ID');
            $table->unsignedInteger("bcss_id")->comment('Bundle Cut Size Shade ID');
            $table->unsignedInteger("created_by")->nullable();
            $table->unsignedInteger("updated_by")->nullable();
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
        Schema::dropIfExists('bundle_cut_slip');
    }
}
