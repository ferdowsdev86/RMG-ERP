<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFdrInterestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.loan_interest_provisions'))
        {
            Schema::create('pms.loan_interest_provisions', function (Blueprint $table) {
                $table->id();
                $table->morphs('subject');
                $table->timestamp('interest_date')->useCurrent();
                $table->unsignedInteger('days', 11);
                $table->double('interest_rate')->default(0);
                $table->double('interest_amount')->default(0);
                $table->unsignedBigInteger('debit_acc')->default(0);
                $table->unsignedBigInteger('credit_acc');
                $table->unsignedTinyInteger('status');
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
        Schema::dropIfExists('pms.loan_interest_provisions');
    }
}
