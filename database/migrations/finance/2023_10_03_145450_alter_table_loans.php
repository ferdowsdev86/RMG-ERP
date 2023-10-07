<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableLoans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->date('draw_date');
            $table->date('maturity_date');
            $table->date('satelment_date');
            $table->unsignedSmallInteger('method_actual');
            $table->double('interest_amount', 16, 2);
            $table->unsignedTinyInteger('currency_id');
            $table->string('purpose')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('draw_date');
            $table->dropColumn('maturity_date');
            $table->dropColumn('satelment_date');
            $table->dropColumn('method_actual');
            $table->dropColumn('interest_amount');
            $table->dropColumn('currency_id');
            $table->dropColumn('purpose');
        });
    }
}
