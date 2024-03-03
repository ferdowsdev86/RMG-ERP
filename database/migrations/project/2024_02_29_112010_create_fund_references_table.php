<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFundReferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.fund_references'))
        {
            Schema::create('pms.fund_references', function (Blueprint $table) {
                $table->id();
                $table->string('fr_name')->unique()->comment("Fund Reference Name");
                $table->string('fr_sname')->unique()->comment("Fund Reference Short Name");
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
        Schema::dropIfExists('fund_references');
    }
}
