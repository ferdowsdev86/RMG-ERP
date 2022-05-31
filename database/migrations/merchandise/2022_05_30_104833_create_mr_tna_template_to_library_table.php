<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMrTnaTemplateToLibraryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mr_tna_template_to_library'))
        {
            Schema::create('mr_tna_template_to_library', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('mr_tna_template_id');
                $table->foreign('mr_tna_template_id')->references('id')->on('mr_tna_template');
                $table->unsignedInteger('mr_tna_library_id');
                $table->foreign('mr_tna_library_id')->references('id')->on('mr_tna_library');
                $table->string('offset_day',50)->nullable();
                $table->integer('serial')->nullable();
                $table->enum('tna_temp_logic',['OK to Begin', 'DCD or FOB']);
                $table->unsignedInteger('created_by')->nullable();
                $table->foreign('created_by')->references('id')->on('users');
                $table->unsignedInteger('updated_by')->nullable();
                $table->foreign('updated_by')->references('id')->on('users');
                $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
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
        Schema::dropIfExists('mr_tna_template_to_library');
    }
}
