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
        Schema::create('transmittal_requests', function (Blueprint $table) {
            $table->id('transmittal_requests_id');
            $table->foreignId('transmittal_id')->constrained()->onDelete('cascade');
            $table->foreignId('request_id')->constrained('budget_request','request_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transmittal_requests');
    }
};
