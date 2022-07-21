<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('buyer_addresses'))
        {
            Schema::create('buyer_addresses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_buyer_id');
                $table->string('type',50);
                $table->string('road')->nullable();
                $table->string('village')->nullable();
                $table->string('city');
                $table->string('zip');
                $table->unsignedBigInteger('country_id');
                $table->text('address')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('buyer_addresses');
    }
}
