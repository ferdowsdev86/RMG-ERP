<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierBankAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('supplier_bank_accounts'))
        {
            Schema::create('supplier_bank_accounts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_supplier_id');
                $table->string('account_name');
                $table->string('account_no');
                $table->unsignedBigInteger('bank_id');
                $table->unsignedBigInteger('bank_branch_id')->nullable();
                $table->unsignedBigInteger('currency_id')->nullable();
                $table->string('bank_guarantee')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('supplier_bank_accounts');
    }
}
