<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankDocSubmissionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.bank_doc_submission'))
        {
            Schema::create('mbmcomm.bank_doc_submission', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique()->nullable();
                $table->unsignedBigInteger('bank_id');
                $table->unsignedBigInteger('notify_party_id');
                $table->string('bank_documents_headings')->nullable();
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
        Schema::dropIfExists('mbmcomm.bank_doc_submission');
    }
}
