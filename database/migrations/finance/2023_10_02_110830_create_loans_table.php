<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('loan_type_id');
            $table->bigInteger('bank_account_id');
            $table->string('code');
            $table->string('name');
            $table->text('desc')->nullable()->default(null);
            $table->enum('cycle', ['monthly', 'quarterly', 'semianually', 'annually'])->default('monthly');
            $table->double('principal')->default(0);
            $table->double('interest_rate')->default(0);
            $table->double('number_of_installments')->default(0);
            $table->double('installment_amount')->default(0);
            $table->date('first_installment_date');
            $table->date('interest_calculation_start_from');
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
            $table->text('attachments')->nullable()->default(null);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable()->default(null);
            $table->timestamp('deleted_at')->nullable()->default(null);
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
        Schema::dropIfExists('loans');
    }
}
