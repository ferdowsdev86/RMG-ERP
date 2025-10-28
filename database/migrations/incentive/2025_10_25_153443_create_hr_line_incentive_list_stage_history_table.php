<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHrLineIncentiveListStageHistoryTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('hr_line_incentive_list_stage_history', function (Blueprint $table) {
            $table->id();

            $table->enum('is_hr_confirm', ['pending', 'confirmed', 'rejected'])
                ->default('pending')
                ->comment('HR confirmation status');

            $table->text('hr_confirm_comment')->nullable()->comment('HR comment during confirmation');
            $table->dateTime('hr_confirm_date')->nullable()->comment('Date when HR confirmed or rejected');

            $table->enum('is_audit_confirm', ['pending', 'confirmed', 'rejected'])
                ->default('pending')
                ->comment('Audit confirmation status');

            $table->text('audit_confirm_comment')->nullable()->comment('Audit comment during confirmation');
            $table->dateTime('audit_confirm_date')->nullable()->comment('Date when Audit confirmed or rejected');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('hr_line_incentive_list_stage_history');
    }
}
