<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrSupplierPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_supplier_payments'))
        {
            Schema::create('mr_supplier_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_supplier_id');
                $table->unsignedBigInteger('payment_term_id');
                $table->float('payment_percent')->nullable();
                $table->integer('day_duration')->nullable();
                $table->enum('type',['1','2'])->default('1')->comment("1=Paid,2=Due");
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
        Schema::dropIfExists('mr_supplier_payments');
    }
}
