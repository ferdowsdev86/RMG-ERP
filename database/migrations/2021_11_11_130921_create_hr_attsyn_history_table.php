<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrAttsynHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hr_attsyn_history', function (Blueprint $table) {
            $table->id();
            $table->integer('devid');
            $table->string('user_id', 15);
            $table->timestamp('devdt');
            $table->timestamp('entry_at');
            $table->tinyInteger('status')->default('0');
            $table->timestamps();
            $table->unique(['user_id', 'devdt']);
            $table->index('status', 'devid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hr_attsyn_history');
    }
}
