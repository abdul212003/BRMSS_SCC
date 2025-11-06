<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('budget_request', function (Blueprint $table) {
        $table->boolean('is_printed')->default(false);
        $table->timestamp('printed_at')->nullable();
    });
}

public function down(): void
{
    Schema::table('budget_request', function (Blueprint $table) {
        $table->dropColumn(['is_printed', 'printed_at']);
    });
}

};
