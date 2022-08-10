<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrNotifyPartyContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_notify_party_contacts'))
        {
            Schema::create('mr_notify_party_contacts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('notify_party_id');
                $table->string('name');
                $table->string('contact_no')->nullable();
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
        Schema::dropIfExists('mr_notify_party_contacts');
    }
}
