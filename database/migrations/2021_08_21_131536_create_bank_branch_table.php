<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankBranchTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('bank_branch'))
        {
            Schema::create('bank_branch', function (Blueprint $table) {
                $table->id();
                $table->integer('bank_id')->unsigned();
                $table->string('branch_code',10)->nullable();
                $table->string('branch_name',50)->nullable();
                $table->string('routing_no',20)->default('0');
                $table->tinyInteger('status')->default('1');
                $table->integer('created_by')->nullable();
                $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('bank_branch');
    }
}
