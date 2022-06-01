<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTnaActionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_tna_action'))
        {
            Schema::create('mr_tna_action', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('tna_action_id');
                $table->tinyInteger('tna_action_type')->comment('1=Style,2=Order');
                $table->unsignedInteger('mr_tna_library_id');
                $table->foreign('mr_tna_library_id')->references('id')->on('mr_tna_library');
                $table->date('tna_action_date')->nullable()->comment('Action Complete Date');
                $table->date('new_date')->nullable()->comment('Overwrite System Date');
                $table->json('data')->nullable();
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
        Schema::dropIfExists('mr_tna_action');
    }
}
