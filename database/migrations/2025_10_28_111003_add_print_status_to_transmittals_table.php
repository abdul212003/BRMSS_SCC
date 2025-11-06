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
            $table->boolean('is_printed')->default(false)->after('total_amount');
            $table->timestamp('printed_at')->nullable()->after('is_printed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transmittals', function (Blueprint $table) {
            $table->dropColumn(['is_printed', 'printed_at']);
        });
    }
};
