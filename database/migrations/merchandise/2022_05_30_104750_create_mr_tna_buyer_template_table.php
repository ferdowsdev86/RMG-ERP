<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTnaBuyerTemplateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_tna_buyer_template'))
        {
            Schema::create('mr_tna_buyer_template', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('mr_buyer_b_id')->nullable();
                $table->foreign('mr_buyer_b_id')->references('b_id')->on('mr_buyer');
                $table->unsignedInteger('mr_tna_template_id')->nullable();
                $table->foreign('mr_tna_template_id')->references('id')->on('mr_tna_template');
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
        Schema::dropIfExists('mr_tna_buyer_template');
    }
}
