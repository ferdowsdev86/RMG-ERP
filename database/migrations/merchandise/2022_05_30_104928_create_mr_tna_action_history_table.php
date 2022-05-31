<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTnaActionHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_tna_action_history'))
        {
            Schema::create('mr_tna_action_history', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_tna_action_id')->nullable();
                $table->foreign('mr_tna_action_id')->references('id')->on('mr_tna_action');
                $table->date('tna_action_date')->nullable();
                $table->string('comment')->nullable();
                $table->json('temp_data')->nullable();
                $table->tinyInteger('action_status')->default('3')->comment('1=Done,2=Late Done,3=Not Done,4=Date Changed');
                $table->unsignedInteger('created_by')->nullable();
                $table->foreign('created_by')->references('id')->on('users');
                $table->unsignedInteger('updated_by')->nullable();
                $table->foreign('updated_by')->references('id')->on('users');
                $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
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
        Schema::dropIfExists('mr_tna_action_history');
    }
}
