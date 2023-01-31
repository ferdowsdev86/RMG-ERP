<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportBillCategoryTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.import_bill_category_types'))
        {
            Schema::create('mbmcomm.import_bill_category_types', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('imp_bill_cat_id');
                $table->foreign('imp_bill_cat_id')->references('id')->on('mbmcomm.import_bill_categories');
                $table->string('type_name');
                $table->enum('calculation',['1','2'])->default(1)->comment("1=Include,2=Exclude");
                $table->enum('status',['0','1'])->default(1)->comment("0=Inactive,1=Active");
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
        Schema::dropIfExists('import_bill_category_types');
    }
}
