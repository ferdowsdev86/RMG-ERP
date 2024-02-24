<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductCcAgCoaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.product_cc_ag_coa'))
        {
            Schema::create('pms.product_cc_ag_coa', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cc_id')->comment("Cost Center ID");
                $table->unsignedBigInteger('ag_id')->comment("Account Group ID");
                $table->unsignedBigInteger('coa_id')->comment("Chart Of Account ID");
                $table->unsignedBigInteger('product_id')->comment("Product ID");
                $table->string('product_type');
                $table->unique(['cc_id', 'ag_id', 'coa_id','product_id','product_type']);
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
        Schema::dropIfExists('pms.cc_ag_coa');
    }
}
