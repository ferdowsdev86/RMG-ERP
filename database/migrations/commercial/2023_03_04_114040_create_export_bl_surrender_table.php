<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportBlSurrenderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.export_bl_surrender'))
        {
        Schema::create('mbmcomm.export_bl_surrender', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable();
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('bank_branch_id');
            $table->unsignedBigInteger('forwarded_id');
            $table->unsignedBigInteger('type');
            $table->unsignedBigInteger('notify_party_id');
            $table->unsignedBigInteger('unit_id');
            $table->date('date');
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
        Schema::dropIfExists('mbmcomm.export_bl_surrender');
    }
}
