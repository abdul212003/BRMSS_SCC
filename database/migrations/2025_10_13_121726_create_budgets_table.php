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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id('budget_id');
            $table->string('department');
            $table->string('school_year');
            $table->decimal('asset', 10, 2)->default(0);
            $table->decimal('office_supply', 10, 2)->default(0);
            $table->decimal('postage', 10, 2)->default(0);
            $table->decimal('printing', 10, 2)->default(0);
            $table->decimal('reservation', 10, 2)->default(0);
            $table->decimal('student_dev', 10, 2)->default(0);
            $table->decimal('faculty_dev', 10, 2)->default(0);
            $table->decimal('sem_training', 10, 2)->default(0);
            $table->decimal('institutional_mem', 10, 2)->default(0);
            $table->decimal('community_extension', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
