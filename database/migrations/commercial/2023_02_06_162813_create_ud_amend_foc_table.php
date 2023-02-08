<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUdAmendFocTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ud_amend_foc'))
        {
            Schema::create('mbmcomm.ud_amend_foc', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ud_master_id');
                $table->unsignedBigInteger('ud_amend_id');
                $table->unsignedBigInteger('sales_contract_id');
                $table->unsignedBigInteger('import_foc_id');
                $table->unsignedBigInteger('import_foc_booking_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('mr_cat_item_id');
                $table->unsignedBigInteger('mr_cat_item_mcat_id');
                $table->string('uom_name');
                $table->double('garments_qty')->default(0);
                $table->double('consumption')->default(0);
                $table->double('imp_qty')->default(0);
                $table->double('booking_unit_price')->default(0);
                $table->double('imp_value')->default(0);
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
        Schema::dropIfExists('ud_amend_foc');
    }
}
