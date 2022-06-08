<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTeamUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_team_user'))
        {
            Schema::create('mr_team_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mr_team_id');
                $table->unsignedBigInteger('user_id');
                $table->integer('serial')->nullable();
                $table->tinyInteger('team_lead')->comment('1=Yes,2=No');
                $table->tinyInteger('status')->default('1')->comment('0=Inactive,1=Active');
                $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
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
        Schema::dropIfExists('mr_team_user');
    }
}
