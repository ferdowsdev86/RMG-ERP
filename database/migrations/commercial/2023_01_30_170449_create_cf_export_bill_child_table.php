<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCfExportBillChildTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.cf_export_bill_child'))
        {
            Schema::create('mbmcomm.cf_export_bill_child', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('bill_master_id');
                $table->unsignedBigInteger('imp_bill_cat_id');
                $table->unsignedBigInteger('imp_bill_type_id');
                $table->enum('calculation',['1','2'])->default(1)->comment("1=Include,2=Exclude");
                $table->double('amount',8,2)->default(0);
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
        Schema::dropIfExists('cf_import_bill_child');
    }
}
