<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetForcastingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.budget_forcasting_details'))
        {
            Schema::create('mbmcomm.budget_forcasting_details', function (Blueprint $table) {
                $table->id();
                $table->date('start_date');
                $table->date('end_date');
                $table->json('received')->nullable();
                $table->json('received_po')->nullable();
                $table->json('transit')->nullable();
                $table->json('transit_po')->nullable();
                $table->json('transit_two')->nullable();
                $table->json('transit_two_po')->nullable();
                $table->json('expected')->nullable();
                $table->json('expected_po')->nullable();
                $table->json('merchandise_po')->nullable();
                $table->json('comm_po')->nullable();
                $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('budget_forcasting_details');
    }
}
