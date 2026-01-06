<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonthlyReceivableHistoriesTable extends Migration
{
    public function up()
    {
        if(!Schema::hasTable('history.monthly_receivable_histories'))
        {
            Schema::create('history.monthly_receivable_histories', function (Blueprint $table) {
                $table->id();
                $table->date('snap_date');
                $table->date('from_date');
                $table->date('to_date');
                $table->json('history');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('history.monthly_receivable_histories');
    }
}
