<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetupSubCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('setup_sub_categories')){
            Schema::connection('mysql_store')->create('setup_sub_categories', function (Blueprint $table) {
                $table->id();
                $table->integer('category_id');
                $table->string('name');
                $table->string('tag')->nullable();
                $table->string('description');
                $table->integer('status')->default(1);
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
        Schema::connection('mysql_store')->dropIfExists('setup_sub_categories');
    }
}
