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
        Schema::table('budget_request', function (Blueprint $table) {
            $table->json('items_json')->nullable()->after('amount');
        });

        Schema::table('transaction_history', function (Blueprint $table) {
            $table->json('items_json')->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_request', function (Blueprint $table) {
            $table->dropColumn('items_json');
        });

        Schema::table('transaction_history', function (Blueprint $table) {
            $table->dropColumn('items_json');
        });
    }
};
