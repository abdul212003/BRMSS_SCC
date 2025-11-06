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
        Schema::table('transmittals', function (Blueprint $table) {
            $table->integer('unprinted_request_count')->default(0)->after('total_amount');
            $table->integer('printed_request_count')->default(0)->after('unprinted_request_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transmittals', function (Blueprint $table) {
            $table->dropColumn(['unprinted_request_count', 'printed_request_count']);
            
            // Restore old column if it was dropped
            // $table->integer('request_count')->default(0);
        });
    }
};
