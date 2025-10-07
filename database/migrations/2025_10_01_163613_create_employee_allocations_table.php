<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeAllocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_allocations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('unit_id')->nullable();
            $table->integer('trade_id');
            $table->string('line_id')->nullable();
            $table->integer('emp_id')->nullable();
            $table->string('emp_name')->nullable(); // Changed to string
            $table->decimal('amount', 10, 2)->nullable(); // Changed to decimal
            $table->date('date')->nullable(); // Changed to date
            $table->integer('employee_count')->nullable(); // New field
            $table->decimal('rate', 8, 2)->nullable(); // New field
            $table->text('remark')->nullable(); // New field
            $table->integer('total_employees')->nullable(); // New field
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
        Schema::dropIfExists('employee_allocations');
    }
}
