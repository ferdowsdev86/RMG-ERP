<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonthlyExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.monthly_expenses'))
        {
            Schema::create('pms.monthly_expenses', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('unit_id');
                $table->unsignedInteger('coa_id');
                $table->string('month',10);
                $table->integer('year');
                $table->double('amount');
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('pms.monthly_expenses');
    }
}
