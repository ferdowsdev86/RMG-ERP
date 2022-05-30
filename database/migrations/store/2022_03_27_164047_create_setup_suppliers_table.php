<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSetupSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('setup_suppliers')){
            Schema::connection('mysql_store')->create('setup_suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('sup_name');
                $table->string('sup_address');
                $table->string('phone',20);
                $table->string('email');
                $table->string('sup_type');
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
        Schema::connection('mysql_store')->dropIfExists('setup_suppliers');
    }
}
