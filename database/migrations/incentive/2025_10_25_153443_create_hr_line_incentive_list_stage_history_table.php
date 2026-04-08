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

            $table->unsignedBigInteger('hr_by')->nullable()->after('hr_confirm_date')
                ->comment('User ID who took HR action');

            $table->unsignedBigInteger('audit_by')->nullable()->after('audit_confirm_date')
                ->comment('User ID who took Audit action');

            $table->unsignedBigInteger('parent_id')->nullable()->after('id')
                ->comment('Points to previous stage record when a new cycle begins');

            $table->foreign('parent_id')->references('id')->on('hr_line_incentive_list_stage_history')
                ->nullOnDelete();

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
