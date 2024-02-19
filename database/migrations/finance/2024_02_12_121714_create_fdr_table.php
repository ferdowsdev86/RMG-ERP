<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFdrTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.fdr'))
        {
            Schema::create('pms.fdr', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->unsignedBigInteger('unit_id')->comment("HR Unit ID");
                $table->unsignedBigInteger('db_id')->comment("Debit Bank Account ID");
                $table->unsignedBigInteger('cb_id')->comment("Credit Bank Account ID");
                $table->unsignedBigInteger('lb_id')->nullable()->comment("Lien Bank Account ID");
                $table->string('lien_purpose')->nullable();
                $table->date('opening_date');
                $table->date('maturity_date');
                $table->integer('tenor_days');
                $table->double('amount');
                $table->double('interest_rate')->comment("Current Interest Rate");
                $table->double('interest_amount');
                $table->double('final_interest_amount')->nullable()->comment("Settlement Interest Amount");
                $table->enum('owner_type',[1,2])->comment("1=Company,2=MD. SIR");
                $table->enum('encash_type',[1,2,3])->default(1)->comment("1=Running,2=Encash,3=Renew");
                $table->string('fund_source')->nullable();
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
        Schema::dropIfExists('pms.fdr');
    }
}
