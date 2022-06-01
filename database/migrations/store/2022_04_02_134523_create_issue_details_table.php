<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIssueDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('issue_details')){
            Schema::connection('mysql_store')->create('issue_details', function (Blueprint $table) {
                $table->id();
                $table->integer('issue_id');
                $table->integer('item_id');
                $table->integer('uom_id');
                $table->integer('rack_id');
                $table->float('qty');
                $table->float('stock_qty');
                $table->float('request_qty');
                $table->string('description');
                $table->text('qty_seg');
                $table->float('price');
                $table->float('price');
                $table->float('total_price');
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
        Schema::connection('mysql_store')->dropIfExists('issue_details');
    }
}
