<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportBillCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.import_bill_categories'))
        {
            Schema::create('mbmcomm.import_bill_categories', function (Blueprint $table) {
                $table->id();
                $table->string('cat_name')->unique();
                $table->enum('type',['0','1'])->comment("0=Micellaneous Cost,1=Charges");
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
        Schema::dropIfExists('import_bill_categories');
    }
}
