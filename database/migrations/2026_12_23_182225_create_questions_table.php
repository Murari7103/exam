<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            // Question content
            $table->longText('question_text');
            $table->string('question_image')->nullable();

            // Answer options
            $table->longText('option_a');
            $table->longText('option_b');
            $table->longText('option_c');
            $table->longText('option_d');

            // Correct answer
            $table->string('correct_answer', 1);

            // Explanation
            $table->longText('explanation')->nullable();

            // Classification
            $table->string('exam_category')->nullable();
            $table->string('subject')->nullable();
            $table->string('topic')->nullable();

            // Difficulty
            $table->enum('difficulty', [
                'easy',
                'medium',
                'hard'
            ])->default('medium');

            // Marks
            $table->decimal('marks', 6, 2)->default(1);
            $table->decimal('negative_marks', 6, 2)->default(0);

            // Status
            $table->boolean('is_active')->default(true);

            // Question creator
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(['exam_category', 'subject', 'topic']);
            $table->index(['difficulty', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
