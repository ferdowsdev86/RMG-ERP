<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionOutputActionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('production_output_actions', function (Blueprint $table) {
            $table->id();
            $table->date('production_date');
            $table->unsignedBigInteger("daily_production_id");
            $table->unsignedBigInteger('hr_line_id');
            $table->enum('action', ['increment', 'decrement']);
            $table->unsignedInteger("created_by");
            $table->unsignedInteger("updated_by")->nullable();
            $table->timestamps();

            // $table->foreign('daily_production_id')->referance('id')->on('daily_productions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('production_output_actions');
    }
}
