<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('company')){
            Schema::connection('mysql_store')->create('company', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50);
                $table->integer('ref_id')->default(0);
                $table->string('logo', 171);
                $table->string('phone', 12);
                $table->text('address');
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
        Schema::connection('mysql_store')->dropIfExists('company');
    }
}
