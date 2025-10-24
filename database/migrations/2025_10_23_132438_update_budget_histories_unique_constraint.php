<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budget_histories', function (Blueprint $table) {
            // Drop the existing unique constraint on department only
            $table->dropUnique(['department']);
            
            // Add composite unique constraint on department and school_year
            $table->unique(['department', 'school_year']);
        });
    }

    public function down(): void
    {
        Schema::table('budget_histories', function (Blueprint $table) {
            // Drop the composite unique constraint
            $table->dropUnique(['department', 'school_year']);
            
            // Re-add the original unique constraint
            $table->unique(['department']);
        });
    }
};