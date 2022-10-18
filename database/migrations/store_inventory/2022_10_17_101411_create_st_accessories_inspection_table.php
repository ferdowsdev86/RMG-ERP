<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStAccessoriesInspectionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_store_inventory.st_accessories_inspection'))
        {
            Schema::create('mbm_store_inventory.st_accessories_inspection', function (Blueprint $table) {
                $table->id();
                $table->string('acc_code')->unique();
                $table->unsignedBigInteger('inspection_id');
                $table->unsignedBigInteger('gi_child_id');
                $table->integer('received_qty')->nullable();
                $table->integer('checked_qty')->nullable();
                $table->integer('total_critical_pt')->nullable();
                $table->integer('total_major_pt')->nullable();
                $table->integer('total_minor_pt')->nullable();
                $table->integer('total_pt')->nullable();
                $table->enum('inspection_result',['0','1','2'])->default('0')->comment("0-None,1=Pass,2=Fail");
                $table->enum('metal_detect_result',['0','1','2'])->default('0')->comment("0-None,1=Pass,2=Fail");
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('accessories_inspection');
    }
}
