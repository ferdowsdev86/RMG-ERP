<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetupItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('setup_items')){
            Schema::connection('mysql_store')->create('setup_items', function (Blueprint $table) {
                $table->id();
                $table->integer('sub_category_id');
                $table->string('item_code',50);
                $table->string('bar_code',20);
                $table->string('item_name');
                $table->string('description');
                $table->integer('status')->dufault(1);
                $table->integer('created_by')->default(0);
                $table->integer('updated_by')->default(0);
                $table->softDeletes();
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
        Schema::connection('mysql_store')->dropIfExists('setup_items');
    }
}
