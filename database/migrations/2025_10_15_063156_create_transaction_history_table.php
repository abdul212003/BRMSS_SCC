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
        Schema::create('transaction_history', function (Blueprint $table) {
            $table->id('history_id');
            $table->foreignId('request_id')->constrained('budget_request', 'request_id');
            $table->string('department');
            $table->string('requested_by');
            $table->string('payee');
            $table->text('particulars');
            $table->string('source_of_fund');
            $table->string('unit_head');
            $table->string('division_head');
            $table->integer('quantity');
            $table->string('unit');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('amount', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('transaction_type');
            $table->string('transaction_purpose');
            $table->string('status');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_history');
    }
};
