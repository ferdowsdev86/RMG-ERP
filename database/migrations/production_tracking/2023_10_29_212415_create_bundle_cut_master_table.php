<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBundleCutMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_production.bundle_cut_master', function (Blueprint $table) {
            $table->id();
            $table->integer('code')->unique();
            $table->integer('cut_no')->index();
            $table->unsignedInteger("stl_id");
            $table->unsignedInteger("po_id");
            $table->string("body")->nullable();
            $table->integer("start_no")->nullable();
            $table->integer("bundle_start_no")->nullable();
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
        Schema::dropIfExists('bundle_cut_master');
    }
}
