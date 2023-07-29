<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHourlyProductionOutputsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hourly_production_outputs', function (Blueprint $table) {
            $table->id();
            $table->date('production_date');
            $table->unsignedBigInteger("daily_production_id");
            $table->unsignedBigInteger('hr_line_id');
            $table->unsignedTinyInteger("nth_hour");
            $table->unsignedInteger("prod_qty");
            $table->unsignedInteger("created_by");
            $table->unsignedInteger("updated_by")->nullable();
            $table->timestamps();

            $table->unique(['daily_production_id', 'hr_line_id', 'nth_hour']);

            $table->foreign('daily_production_id')->referance('id')->on('daily_productions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hourly_production_outputs');
    }
}
