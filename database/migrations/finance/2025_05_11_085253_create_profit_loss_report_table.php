<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfitLossReportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pms.profit_loss_report', function (Blueprint $table) {
            $table->id();
            $table->string('month',10);
            $table->year('year');
            $table->unsignedBigInteger('unit_id');
            $table->longText('ledger_data');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->unique(['month','year','unit_id'],'month_year_unit');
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
        Schema::dropIfExists('pms.profit_loss_report');
    }
}
