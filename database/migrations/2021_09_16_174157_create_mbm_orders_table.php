<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMbmOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_orders', function (Blueprint $table) {
            $table->id();
            $table->string('byr',10)->nullable();
            $table->string('br1',100)->nullable();
            $table->string('br2',100)->nullable();
            $table->string('gdes',100)->nullable();
            $table->string('qcat',100)->nullable();
            $table->date('gdd',100);
            $table->integer('qty');
            $table->string('mbm_order',100)->unique();
            $table->string('fno',100)->nullable();
            $table->string('mon',100)->nullable();
            $table->string('yr',100)->nullable();
            $table->string('order_type',100)->nullable();
            $table->string('o_status',100)->nullable();
            $table->string('gdes1',100)->nullable();
            $table->string('ur_march',100)->nullable();
            $table->string('br_march',100)->nullable();
            $table->string('prod_status',100)->nullable();
            $table->date('prod_class_dt',100);
            $table->string('ssn',100)->nullable();
            $table->string('dname',100)->nullable();
            $table->string('g_type',100)->nullable();
            $table->string('g_type1',100)->nullable();
            $table->string('rsv_code',100)->nullable();
            $table->string('gdes_code',100)->nullable();
            $table->string('pic',100)->nullable();
            $table->string('o_can',100)->nullable();
            $table->string('qcat_status',100)->nullable();
            $table->string('mil_infd',100)->nullable();
            $table->string('mil_paid',100)->nullable();
            $table->string('company',100)->nullable();
            $table->string('auto_code',100)->nullable();
            $table->string('userid',100)->nullable();
            $table->date('inputdt',100);
            $table->string('bgn_ok',100)->nullable();
            $table->date('pcd',100)->nullable();
            $table->string('final',100)->nullable();
            $table->string('fob',100)->nullable();
            $table->string('erp_id',100)->nullable();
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
        Schema::dropIfExists('mbm_orders');
    }
}
