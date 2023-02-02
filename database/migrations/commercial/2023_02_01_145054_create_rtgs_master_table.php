<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRtgsMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.rtgs_master'))
        {
            Schema::create('mbmcomm.rtgs_master', function (Blueprint $table) {
                $table->id();
                $table->string('code',50)->unique();
                $table->unsignedBigInteger('from_bank_id');
                $table->string('from_bank_ac',50)->nullable();
                $table->unsignedBigInteger('to_bank_id');
                $table->string('to_bank_ac',50)->nullable();
                $table->double('rtgs_amount',8,2)->default(0);
                $table->double('total_amount',8,2)->default(0);
                $table->json('attention')->nullable();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->date('date');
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
        Schema::dropIfExists('rtgs_master');
    }
}
