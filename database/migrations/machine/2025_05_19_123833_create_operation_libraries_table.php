<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationLibrariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        if(!Schema::hasTable('mbm_ie.operation_libraries'))
        {
            Schema::create('mbm_ie.operation_libraries', function (Blueprint $table) {
                $table->id();
                $table->string('operation_name')->unique();
                $table->tinyInteger('operation_type')->comment("1=Very Critical,2=Critical,3=Semi Critical,4=Basic");
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('mbm_ie.operation_libraries');
    }
}
