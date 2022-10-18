<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStAccOnePtFivePointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_store_inventory.st_acc_one_pt_five_points'))
        {
            Schema::create('mbm_store_inventory.st_acc_one_pt_five_points', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('inspection_id');
                $table->unsignedBigInteger('ins_acc_id');
                $table->unsignedBigInteger('check_point_id');
                $table->integer('critical')->nullable();
                $table->integer('major')->nullable();
                $table->integer('minor')->nullable();
                $table->text('description')->nullable();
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
        Schema::dropIfExists('acc_one_pt_five_ins_point');
    }
}
