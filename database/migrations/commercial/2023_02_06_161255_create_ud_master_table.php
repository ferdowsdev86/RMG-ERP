<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUdMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.ud_master'))
        {
            Schema::create('mbmcomm.ud_master', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('file_id');
                $table->string('ud_no',50)->unique();
                $table->date('ud_date');
                $table->text('remarks')->nullable();
                $table->json('summary');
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
        Schema::dropIfExists('ud_master');
    }
}
