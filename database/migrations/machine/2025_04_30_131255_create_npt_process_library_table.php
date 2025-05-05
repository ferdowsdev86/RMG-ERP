<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNptProcessLibraryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('mbm_ie.npt_process_library'))
        {
            Schema::create('mbm_ie.npt_process_library', function (Blueprint $table) {
                $table->id();
                $table->string('process_name', 250)->unique();
                $table->tinyInteger('elc_status')->default('0')->comment('Electrician Status 0=No, 1=Yes');
                $table->integer('elc_head_mail_time')->nullable()->comment('Electrician Head Mail Time');
                $table->integer('factory_head_mail_time')->nullable()->comment('Electrician Head Mail Time');
                $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('mbm_ie.npt_process_library');
    }
}
