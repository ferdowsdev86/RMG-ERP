<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetupItemGenericNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        if(!Schema::connection('mysql_store')->hasTable('setup_item_generic_names'))
        {
            Schema::connection('mysql_store')->create('setup_item_generic_names', function (Blueprint $table) {
                $table->id();
                $table->integer('item_id');
                $table->string('generic_name');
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
        Schema::connection('mysql_store')->dropIfExists('setup_item_generic_names');
    }
}
