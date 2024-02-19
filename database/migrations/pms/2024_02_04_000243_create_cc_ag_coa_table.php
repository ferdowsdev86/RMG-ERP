<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCcAgCoaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.cc_ag_coa'))
        {
            Schema::create('pms.cc_ag_coa', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('cc_id')->comment("Cost Center ID");
                $table->unsignedBigInteger('ag_id')->comment("Account Group ID");
                $table->unsignedBigInteger('coa_id')->comment("Chart Of Account ID");
                $table->unsignedBigInteger('cat_id')->comment("Category ID");
                $table->string('cat_type');
                $table->unique(['cc_id', 'ag_id', 'coa_id','cat_id','cat_type']);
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
