<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIcMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ic_master'))
        {
            Schema::create('mbmcomm.ic_master', function (Blueprint $table) {
                $table->id();
                $table->string('code',100)->unique();
                $table->unsignedBigInteger('ic_id')->comment('insurance comapny id');
                $table->date('payment_date');
                $table->double('amount');
                $table->string('particular',250);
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
        Schema::dropIfExists('mbmcomm.ic_master');
    }
}
