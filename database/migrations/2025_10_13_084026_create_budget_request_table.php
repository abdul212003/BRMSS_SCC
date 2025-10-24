<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('budget_request', function (Blueprint $table) {
            $table->id('request_id');
            $table->date('date');
            // $table->string('name');
            $table->string('email');
            $table->string('department');
            $table->string('requested_by');
            $table->string('source_of_fund');
            $table->string('unit_head');
            $table->string('division_head');
            $table->string('payee');
            // $table->integer('number')->nullable();
            $table->integer('quantity');
            $table->string('unit');
            $table->string('particulars');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('amount', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('transaction_type')->nullable();
            $table->text('transaction_purpose')->nullable();
            $table->string('status')->default('pending');
            //Foreign key from transmetall
            $table->unsignedBigInteger('transmittal_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_request');
    }
};
