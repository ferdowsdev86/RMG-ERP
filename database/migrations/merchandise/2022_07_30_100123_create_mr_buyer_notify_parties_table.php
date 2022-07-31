<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrBuyerNotifyPartiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_buyer_notify_parties'))
        {
            Schema::create('mr_buyer_notify_parties', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_buyer_id');
                $table->unsignedBigInteger('country_id');
                $table->string('name');
                $table->string('contact_no');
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
        Schema::dropIfExists('mr_buyer_notify_parties');
    }
}
