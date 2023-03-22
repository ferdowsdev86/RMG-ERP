<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportInsuranceSubmissionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbmcomm.export_insurance_submission'))
        {
        Schema::create('mbmcomm.export_insurance_submission', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->nullable();
            $table->double('total_invoice_value')->nullable();
            $table->double('total_amount')->nullable();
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
        Schema::dropIfExists('mbmcomm.export_insurance_submission');
    }
}
