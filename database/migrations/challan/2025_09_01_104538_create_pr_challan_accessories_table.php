<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrChallanAccessoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_production.pr_challan_accessories'))
        {
            Schema::create('mbm_production.pr_challan_accessories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pr_challan_master_id');
                $table->unsignedBigInteger('st_acc_details_id')->nullable();
                $table->unsignedBigInteger('gate_in_id')->nullable();
                $table->unsignedBigInteger('gate_in_details_id')->nullable();
                $table->unsignedBigInteger('cm_pi_details_id')->nullable();
                $table->tinyInteger('type')->default(0);
                $table->unsignedBigInteger('clr_id')->nullable();
                $table->unsignedBigInteger('uom_id')->nullable();
                $table->double('qty')->default(0);
                $table->string('size')->nullable();
                $table->double('stock_qty')->default(0);
                $table->unsignedBigInteger('mr_cat_item_id')->nullable();
                $table->unsignedBigInteger('art_id')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->unsignedBigInteger('tape_id')->nullable();
                $table->unsignedBigInteger('shade_id')->nullable();
                $table->unsignedBigInteger('tex_id')->nullable();
                $table->string('barcode', 20)->nullable();
                $table->unsignedBigInteger('cm_pi_size_details_id')->nullable();
                $table->unsignedBigInteger('cm_pi_zipper_details_id')->nullable();
                $table->unsignedBigInteger('st_acc_inspection_id')->nullable();
                $table->unsignedBigInteger('st_acc_inspection_sum_id')->nullable();
                $table->string('size_length')->nullable();
                $table->unsignedBigInteger('thread_brand_id')->nullable();
                $table->tinyInteger('depends_on')->default(0);
                $table->double('garments_qty')->default(0);
                $table->unsignedBigInteger('import_child_pi_id')->nullable();
                $table->unsignedBigInteger('import_child_details_id')->nullable();
                $table->double('consumption')->default(0);
                $table->unsignedBigInteger('stl_id')->nullable();
                $table->unsignedBigInteger('po_id')->nullable();
                $table->unsignedBigInteger('size_id')->nullable();
                $table->unsignedBigInteger('unit_id')->nullable();
                $table->unsignedBigInteger('receiver_unit_id')->nullable();
                $table->unsignedBigInteger('gi_order_id')->nullable();
                $table->unsignedBigInteger('bin_id')->nullable();
                $table->unsignedBigInteger('cnt_id')->nullable();
                $table->unsignedBigInteger('b_id')->nullable();
                $table->unsignedBigInteger('sup_id')->nullable();
                $table->string('b_name')->nullable();
                $table->string('sup_name')->nullable();
                $table->unsignedBigInteger('st_inv_id')->nullable();
                $table->string('challan_no')->nullable();
                $table->string('gate_in_code')->nullable();
                $table->unsignedBigInteger('bom_id')->nullable();
                $table->string('stl_no')->nullable();
                $table->string('order_code')->nullable();
                $table->string('po_no')->nullable();
                $table->string('cnt_name')->nullable();
                $table->string('clr_name')->nullable();
                $table->string('art_name')->nullable();
                $table->string('size_no')->nullable();
                $table->string('tape_color')->nullable();
                $table->string('shade_name')->nullable();
                $table->string('tex_name')->nullable();
                $table->string('brand_name')->nullable();
                $table->string('item_name')->nullable();
                $table->decimal('transfer_qty', 15, 4)->default(0);
                $table->unsignedBigInteger('os_order_id')->nullable();
                $table->string('os_order_code')->nullable();
                $table->string('style')->nullable();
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
        Schema::dropIfExists('mbm_production.pr_challan_accessories');
    }
}
