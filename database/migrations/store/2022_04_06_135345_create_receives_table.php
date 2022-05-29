<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('receives')){
            Schema::connection('mysql_store')->create('receives', function (Blueprint $table) {
                $table->id();
                $table->integer('unit_id');
                $table->integer('supplier_id');
                $table->string('invoice_no');
                $table->string('challan_no');
                $table->string('grn_no');
                $table->float('sub_total')->default(0);
                $table->float('discount_amount')->default(0);
                $table->float('paid_amount')->default(0);
                $table->float('due_amount')->default(0);
                $table->date('invoice_date');
                $table->date('challan_date')->nullable();
                $table->date('store_date')->nullable();
                $table->text('remarks');
                $table->integer('created_by');
                $table->integer('updated_by');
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
        Schema::connection('mysql_store')->dropIfExists('receives');
    }
}
