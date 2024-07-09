<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebitNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('debit_notes'))
        {
            Schema::create('debit_notes', function (Blueprint $table) {
                $table->id();
                $table->string('debit_note_no')->unique();
                $table->unsignedInteger('unit_id')->index();
                $table->unsignedInteger('buyer_id')->index();
                $table->unsignedInteger('lien_bank_id')->index()->nullable();
                $table->unsignedInteger('lien_bank_branch_id')->index()->nullable();
                $table->date('debit_note_date');
                $table->double('total_qty');
                $table->double('total_fob');
                $table->double('total_value');
                $table->unsignedInteger('created_by');
                $table->unsignedInteger('updated_by')->nullable();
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
        Schema::dropIfExists('debit_notes');
    }
}
