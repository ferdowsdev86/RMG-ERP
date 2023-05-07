<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStInspectionFabricDraftTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbm_store_inventory.st_inspection_fabric_draft', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inspection_id')->nullable();
            $table->unsignedBigInteger('gi_id')->nullable();
            $table->string('sup_roll_no')->nullable();
            $table->string('roll_no')->nullable();
            $table->string('inv_width')->nullable();
            $table->string('act_width')->nullable();
            $table->string('cutable_width')->nullable();
            $table->string('lot_no')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mbm_store_inventory.fabric_defect_instruction_point');
    }
}
