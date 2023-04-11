<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.elc'))
        {
            Schema::create('mbmcomm.elc', function (Blueprint $table) {
                $table->id();
                $table->string('elc_no',100)->unique();
                $table->date('elc_date');
                $table->unsignedBigInteger('file_id');
                $table->unsignedBigInteger('buyer_id');
                $table->unsignedBigInteger('buyer_bank_id');
                $table->unsignedBigInteger('buyer_bank_branch_id');
                $table->unsignedBigInteger('lean_bank_id');
                $table->unsignedBigInteger('lean_bank_branch_id');
                $table->double('total_qty')->nullable();
                $table->double('total_value')->nullable();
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
        Schema::dropIfExists('elc');
    }
}
