<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFreightAuthorizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mbmcomm.freight_authorizations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('export_master_id')->unique();
            $table->unsignedBigInteger('merchant_user_id');
            $table->unsignedBigInteger('supervisor_user_id')->nullable();
            $table->unsignedBigInteger('head_user_id')->nullable();
            $table->unsignedBigInteger('production_head_user_id')->nullable();
            $table->unsignedBigInteger('wash_head_user_id')->nullable();
            $table->unsignedBigInteger('quality_head_user_id')->nullable();
            $table->unsignedBigInteger('planning_head_user_id')->nullable();
            $table->unsignedBigInteger('store_head_user_id')->nullable();
            $table->unsignedBigInteger('management_user_id')->nullable();
            $table->unsignedBigInteger('audit_user_id')->nullable();
            $table->date('send_date')->comment("Commercial send to merchandiser");
            $table->longText('freight_data');
            $table->longText('reason')->nullable();
            $table->longText('remarks')->nullable();
            $table->tinyInteger('merchant_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('supervisor_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('head_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('production_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('wash_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('quality_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('planning_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('store_status')->default(0)->comment('0=Pending, 1=Done');
            $table->tinyInteger('management_status')->default(0)->comment('0=Pending, 1=Approved, 2=Rejected');
            $table->tinyInteger('audit_status')->default(0)->comment('0=Pending, 1=Approved, 2=Rejected');
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('mbmcomm.freight_authorizations');
    }
}
