<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashRequisitionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.cash_requistion'))
        {
            Schema::create('pms.cash_requistion', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->unsignedInteger('unit_id');
                $table->unsignedInteger('cost_center_id');
                $table->unsignedInteger('author_id');
                $table->unsignedInteger('dept_approved_by')->nullable()->comment("Finance Dpet Approved By");
                $table->unsignedInteger('mgt_approved_by')->nullable()->comment("Management Approved By");
                $table->unsignedInteger('bank_account_id')->nullable();
                $table->unsignedInteger('disburse_by')->nullable();
                $table->string('dept_notifer_id')->nullable()->comment("Finance Department Notifier ID");
                $table->string('mgt_notifer_id')->nullable()->comment("Management Notifier ID");
                $table->double('amount');
                $table->text('author_remarks')->nullable();
                $table->text('dept_remarks')->nullable();
                $table->text('mgt_remarks')->nullable();
                $table->text('requisition_date')->nullable();
                $table->json('history')->nullable();
                $table->tinyInteger('status')->comment("0=Pending,1=Send For Finance Dept. Approval,2=Finance Approved,3=Finance Reject,4=Send For Management Approval,5=Management Approved,6=Management Reject,7=Complete");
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
        Schema::dropIfExists('pms.cash_requistion');
    }
}
