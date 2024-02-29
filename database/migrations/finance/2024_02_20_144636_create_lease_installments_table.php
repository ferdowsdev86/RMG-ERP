<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaseInstallmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.lease_installments'))
        {
            Schema::create('pms.lease_installments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lease_id')->comment("Lease ID");
                $table->date('start_date');
                $table->date('end_date');
                $table->double('opening_amount');
                $table->double('installment_amount');
                $table->double('principle_amount');
                $table->double('interest_amount');
                $table->double('closing_amount');
                $table->double('interest_rate');
                $table->double('per_day_interest');
                $table->integer('tenor_days');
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
        Schema::dropIfExists('lease_installments');
    }
}
