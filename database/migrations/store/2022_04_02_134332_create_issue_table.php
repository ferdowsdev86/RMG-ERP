<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIssueTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::connection('mysql_store')->hasTable('issue')){
            Schema::connection('mysql_store')->create('issue', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('type')->default(0); // 0 for issue, 1 for loan
                $table->string('modal_type')->nullable();
                $table->integer('unit_id');
                $table->integer('department_id')->nullable();
                $table->string('issue_no');
                $table->text('remarks');
                $table->date('issue_date');
                $table->tinyInteger('status');
                $table->integer('requisition_id')->nullable();
                $table->integer('created_by');
                $table->integer('updated_by');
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
        Schema::connection('mysql_store')->dropIfExists('issue');
    }
}
