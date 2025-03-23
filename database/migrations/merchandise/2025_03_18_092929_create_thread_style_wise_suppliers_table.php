<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateThreadStyleWiseSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('thread_style_wise_suppliers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stl_id');
            $table->unsignedBigInteger('supplier_id');
            $table->unique(['stl_id','supplier_id'],'style_supplier');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('thread_style_wise_suppliers');
    }
}
