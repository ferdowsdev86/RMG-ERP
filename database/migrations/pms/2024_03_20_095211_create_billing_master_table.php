<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingMasterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('pms.billing_master'))
        {
            Schema::create('pms.billing_master', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('po_id')->comment("Purchase Order ID");
                $table->string('bill_no');
                $table->date('bill_date');
                $table->double('bill_amount');
                $table->double('paid_amount');
                $table->string('invoice_file');
                $table->string('vat_file')->nullable();
                $table->enum('status',['0','1','2','3'])->comment("0=Pending,1=Sent to audit,2=Audit Approved,3=Audit Rejected");
                $table->enum('payment_status',['0','1','2'])->comment("0=Not Paid,1=Partially Paid,2=Full Paid");
                $table->json('history')->nullable();
                $table->unsignedBigInteger('audited_by')->nullable();
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unique(['po_id', 'bill_no']);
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
        Schema::dropIfExists('billing_master');
    }
}
