<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinStlInterestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fin_stl_interests', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('loan_id');
            $table->date('quarter_end_date');
            $table->tinyInteger('quarter_no');
            $table->integer('num_of_days');
            $table->double('daily_interest_rate');
            $table->double('interest_amount', 16, 2);
            $table->text('remarks')->nullable();
            $table->tinyInteger('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fin_stl_interests');
    }
}
