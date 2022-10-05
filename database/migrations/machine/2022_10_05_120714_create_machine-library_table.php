<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMachineLibraryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        if(!Schema::hasTable('mbm_ie.machine_library'))
        {
            Schema::create('mbm_ie.machine_library', function (Blueprint $table) {
                $table->id();
                $table->string('machine_full_name')->nullable();
                $table->string('machine_short_name')->nullable();
                $table->string('brand_name')->nullable();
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
        //
        Schema::dropIfExists('machine_library');
    }
}
