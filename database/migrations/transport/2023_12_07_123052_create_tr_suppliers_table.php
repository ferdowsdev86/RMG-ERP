<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_transport.tr_suppliers'))
        {
            Schema::create('mbm_transport.tr_suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('name')->index();
                $table->string('code')->unique()->nullable();
                $table->string('mobile')->unique()->nullable();
                $table->string('phone')->unique()->nullable();
                $table->string('email')->unique()->nullable();
                $table->text('address')->nullable();
                $table->string('tin_no')->nullable();
                $table->string('trade_no')->nullable();
                $table->string('owner_name')->nullable();
                $table->string('owner_mobile')->nullable();
                $table->string('owner_nid')->nullable();
                $table->string('owner_photo')->nullable();
                $table->tinyInteger('status')->default(1)->comment("0=Inactive,1=Active");
                $table->integer('created_by')->nullable();
				$table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('tr_suppliers');
    }
}
