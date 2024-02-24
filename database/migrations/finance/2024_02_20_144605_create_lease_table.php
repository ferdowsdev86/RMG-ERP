<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.lease'))
        {
            Schema::create('pms.lease', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('reference_code')->unique();
                $table->unsignedBigInteger('unit_id')->comment("HR Unit ID");
                $table->unsignedBigInteger('da_id')->comment("chart of account ID");
                $table->unsignedBigInteger('cb_id')->comment("Credit Bank Account ID");
                $table->date('opening_date');
                $table->date('maturity_date');
                $table->integer('tenor_days');
                $table->double('total_years');
                $table->integer('total_installment');
                $table->double('amount');
                $table->double('interest_rate')->comment("Current Interest Rate");
                $table->double('interest_amount');
                $table->enum('status',[1,2])->default(1)->comment("1=Open,2=Closed");
                $table->text('remarks')->nullable();
                $table->json('interest_info');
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
        Schema::dropIfExists('lease');
    }
}
