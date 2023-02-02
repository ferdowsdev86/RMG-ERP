<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCfImportBillMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cf_import_bill_master'))
        {
            Schema::create('mbmcomm.cf_import_bill_master', function (Blueprint $table) {
                $table->id();
                $table->string('bill_no',50)->unique();
                $table->unsignedBigInteger('file_id');
                $table->unsignedBigInteger('import_master_id');
                $table->double('total_micellaneous_cost',8,2)->default(0);
                $table->double('total_charge',8,2)->default(0);
                $table->double('grand_total',8,2)->default(0);
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('cf_import_bill_master');
    }
}
