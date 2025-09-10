<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrChallanWashColorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.pr_challan_wash_colors'))
        {
            Schema::create('mbm_production.pr_challan_wash_colors', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pr_challan_master_id');
                $table->unsignedBigInteger('stl_id')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->unsignedBigInteger('clr_id')->nullable();
                $table->string('stl_no')->nullable();
                $table->string('order_code')->nullable();
                $table->string('clr_name')->nullable();
                $table->unsignedInteger('shift_qty')->nullable();
                $table->unsignedInteger('reject_qty')->nullable();
                $table->string('remarks')->nullable();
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
        Schema::dropIfExists('mbm_production.pr_challan_wash_colors');
    }
}
