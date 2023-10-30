<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBundleCutSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.bundle_cut_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger("bcm_id")->comment('Bundle Cut Master ID');
            $table->unsignedInteger("size_id");
            $table->integer("no_of_size")->nullable();
            $table->json("parts")->nullable();
            $table->integer("bundle_qty")->nullable();
            $table->integer("total_bundle")->nullable();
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
        Schema::dropIfExists('bundle_cut_size');
    }
}
