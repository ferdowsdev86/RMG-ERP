<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateThreadSupplierWiseColorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('thread_supplier_wise_colors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tsws_id')->comment("Thread Style Wise Supplier ID");
            $table->foreign('tsws_id', 'fk_tsws')->references('id')->on('thread_style_wise_suppliers')->onDelete('restrict');
            $table->unsignedBigInteger('clr_id');
            $table->longText('color_data');
            $table->unique(['tsws_id','clr_id'],'tsws_color');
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
        Schema::dropIfExists('thread_supplier_wise_colors');
    }
}
