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
            $table->string('BYR',10)->nullable();
            $table->string('BR1',100)->nullable();
            $table->string('BR2',100)->nullable();
            $table->string('GDES',100)->nullable();
            $table->string('QCAT',100)->nullable();
            $table->date('GDD',100);
            $table->integer('QTY');
            $table->string('MBM_ORDER',100)->nullable();
            $table->string('FNO',100)->nullable();
            $table->string('MON',100)->nullable();
            $table->string('YR',100)->nullable();
            $table->string('ORDER_TYPE',100)->nullable();
            $table->string('O_STATUS',100)->nullable();
            $table->string('GDES1',100)->nullable();
            $table->string('UR_MERCH',100)->nullable();
            $table->string('BR_MERCH',100)->nullable();
            $table->string('PROD_STATUS',100)->nullable();
            $table->date('PROD_CLOSE_DT',100);
            $table->string('SSN',100)->nullable();
            $table->string('DNAME',100)->nullable();
            $table->string('G_TYPE',100)->nullable();
            $table->string('G_TYPE1',100)->nullable();
            $table->string('RSV_CODE',100)->nullable();
            $table->string('GDES_CODE',100)->nullable();
            $table->string('PIC',100)->nullable();
            $table->string('O_CAN',100)->nullable();
            $table->string('QCAT_STATUS',100)->nullable();
            $table->string('MIL_INFD',100)->nullable();
            $table->string('MIL_PAID',100)->nullable();
            $table->string('COMPANY',100)->nullable();
            $table->string('AUTO_CODE',100)->nullable();
            $table->string('USERID',100)->nullable();
            $table->date('INPUTDT',100);
            $table->string('BGN_OK',100)->nullable();
            $table->date('PCD',100)->nullable();
            $table->string('FINAL',100)->nullable();
            $table->string('FOB',100)->nullable();
            $table->string('ERP_ID',100)->nullable();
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
