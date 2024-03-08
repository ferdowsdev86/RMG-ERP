<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetDepreciationsTable extends Migration
{

    public function up()
    {
        if(!Schema::hasTable('pms.asset_depreciations'))
        {
            Schema::create('pms.asset_depreciations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('grisi_id')->comment("Goods Received Item Stock In ID");
                $table->unsignedBigInteger('product_id');
                $table->unsignedBigInteger('po_id')->comment("Purchase Order ID");
                $table->unsignedBigInteger('grn_id')->comment("Goods Received Notes ID");
                $table->unsignedBigInteger('project_id');
                $table->date('from_date');
                $table->date('to_date');
                $table->double('depreciation_rate');
                $table->double('amount');
                $table->enum('close_status',['0','1'])->default(0)->comment("0=Opened,1=Closed");
                $table->unsignedBigInteger('created_by');
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }
    }


    public function down()
    {
        Schema::dropIfExists('pms.asset_depreciations');
    }
}
