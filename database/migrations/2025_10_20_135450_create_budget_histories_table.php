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
        Schema::create('budget_histories', function (Blueprint $table) {
            $table->id();
            $table->string('department')->unique();
            $table->string('school_year');
            $table->decimal('asset', 15, 2)->default(0);
            $table->decimal('office_supply', 15, 2)->default(0);
            $table->decimal('postage', 15, 2)->default(0);
            $table->decimal('printing', 15, 2)->default(0);
            $table->decimal('reservation', 15, 2)->default(0);
            $table->decimal('student_dev', 15, 2)->default(0);
            $table->decimal('faculty_dev', 15, 2)->default(0);
            $table->decimal('sem_training', 15, 2)->default(0);
            $table->decimal('institutional_mem', 15, 2)->default(0);
            $table->decimal('community_extension', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();

            $table->index('department');
            $table->index('school_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_histories');
    }
};
