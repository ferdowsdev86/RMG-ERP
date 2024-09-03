<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderAmendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.purchase_order_amends'))
        {
            Schema::create('pms.purchase_order_amends', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('po_id')->comment("Purchase Order ID");
                $table->foreign('po_id')->references('id')->on('pms.purchase_orders')->onDelete('cascade');
                $table->string('amend_no',10);
                $table->tinyInteger('lock_status')->default(0)->comment("0=No,1=Yes");
                $table->tinyInteger('gate_in_status')->default(0)->comment("0=No,1=Partial,2=Full");
                $table->tinyInteger('grn_status')->default(0)->comment("0=No,1=Partial,2=Full");
                $table->tinyInteger('approval_status')->default(0)->comment("0=No,1=Partial,2=Full");
                $table->tinyInteger('bill_status')->default(0)->comment("0=No,1=Yes");
                $table->double('total_price');
                $table->double('discount_percentage')->nullable();
                $table->double('discount')->nullable();
                $table->double('vat_percentage')->nullable();
                $table->double('vat')->nullable();
                $table->double('gross_price');
                $table->string('hod_notifier')->nullable();
                $table->unsignedInteger('hod_approved_by')->nullable();
                $table->unsignedInteger('hod_approved_date')->nullable();
                $table->string('mngmt_notifier')->nullable();
                $table->unsignedInteger('mngmt_approved_by')->nullable();
                $table->unsignedInteger('mngmt_approved_date')->nullable();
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
        Schema::dropIfExists('pms.purchase_order_amends');
    }
}
