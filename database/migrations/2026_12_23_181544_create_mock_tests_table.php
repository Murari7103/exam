<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mock_tests', function (Blueprint $table) {
            $table->id();

            // Basic test information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Exam information
            $table->string('exam_category')->nullable();
            $table->string('subject')->nullable();
            $table->string('topic')->nullable();

            // Test configuration
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->unsignedInteger('total_questions')->default(0);
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->decimal('marks_per_question', 6, 2)->default(1);
            $table->decimal('negative_marks', 6, 2)->default(0);

            // Availability
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            // Admin who created the test
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['is_published', 'exam_category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mock_tests');
    }
};
