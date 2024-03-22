<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.billing_child'))
        {
            Schema::create('pms.billing_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('bm_id')->comment("Billing Master ID");
                $table->unsignedBigInteger('grn_id')->comment("Goods Received Notes ID");
                $table->foreign('bm_id')->references('id')->on('pms.billing_master')->onDelete('cascade');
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
        Schema::dropIfExists('billing_child');
    }
}
