<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_answer', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quizId')->constrained('quiz')->onDelete('cascade');
            $table->foreignId('questionId')->constrained('quiz_question')->onDelete('cascade');
            $table->boolean('active')->default(false);
            $table->boolean('correct')->default(false);
            $table->dateTime('createdAt');
            $table->dateTime('updatedAt')->nullable();
            $table->text('content')->nullable();

            $table->index('quizId', 'idx_answer_quiz');
            $table->index('questionId', 'idx_answer_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answer');
    }
};
