<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSizeAndColorAttributeToMrCatItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mr_cat_item', function (Blueprint $table) {
            $table->unsignedBigInteger('size_attribute_id')->nullable()->after('active_status');
            $table->unsignedBigInteger('color_attribute_id')->nullable()->after('size_attribute_id');

            $table->foreign('size_attribute_id')
                ->references('id')
                ->on('size_attributes')
                ->onDelete('restrict')
                ->onUpdate('restrict');

            $table->foreign('color_attribute_id')
                ->references('id')
                ->on('color_attributes')
                ->onDelete('restrict')
                ->onUpdate('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mr_cat_item', function (Blueprint $table) {
            //
        });
    }
}
