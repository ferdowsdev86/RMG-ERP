<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDailyProductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('daily_productions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pt_daily_line_target_id');
            $table->unsignedBigInteger('stl_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('po_id');
            $table->unsignedBigInteger('clr_id');
            $table->unsignedBigInteger('mr_operation_type_id');
            $table->integer('clr_qty')->default(0);
            $table->integer('prod_qty')->default(0);
            $table->string('status');
            $table->string('washing_status')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('daily_productions');
    }
}
