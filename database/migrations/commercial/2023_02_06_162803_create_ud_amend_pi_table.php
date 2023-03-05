<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUdAmendPiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ud_amend_pi'))
        {
            Schema::create('mbmcomm.ud_amend_pi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ud_master_id');
                $table->unsignedBigInteger('ud_amend_id');
                $table->unsignedBigInteger('sales_contract_id');
                $table->unsignedBigInteger('btb_master_id');
                $table->unsignedBigInteger('import_master_id');
                $table->unsignedBigInteger('import_pi_id')->comment("import_child_item_details id");
                $table->unsignedBigInteger('cm_pi_master_id');
                $table->unsignedBigInteger('cm_pi_details_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('mr_cat_item_mcat_id');
                $table->unsignedBigInteger('mr_cat_item_id');
                $table->unsignedBigInteger('imp_uom_id');
                $table->double('garments_qty')->default(0);
                $table->double('consumption')->default(0);
                $table->double('imp_qty')->default(0);
                $table->double('imp_value')->default(0);
                $table->enum('pi_type',['0','1'])->comment("0=System PI,1=Manual PI");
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
        Schema::dropIfExists('ud_amend_pi');
    }
}
