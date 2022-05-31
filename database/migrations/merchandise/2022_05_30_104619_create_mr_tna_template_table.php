<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTnaTemplateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_tna_template'))
        {
            Schema::create('mr_tna_template', function (Blueprint $table) {
                $table->id();
                $table->string('tna_temp_name',150)->unique();
                $table->string('lead_days',50);
                $table->tinyInteger('type')->comment('1=Style,2=Order,3=Style & Order');
                $table->unsignedBiginteger('created_by')->nullable();
                $table->foreign('created_by')->references('id')->on('users');
                $table->unsignedBiginteger('updated_by')->nullable();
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
        Schema::dropIfExists('mr_tna_template');
    }
}
