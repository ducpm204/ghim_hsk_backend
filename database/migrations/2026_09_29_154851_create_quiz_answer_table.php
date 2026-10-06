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
            $table->foreignId('quiz_id')->constrained('quiz')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('quiz_question')->onDelete('cascade');
            $table->boolean('active')->default(false);
            $table->boolean('correct')->default(false);
            $table->dateTime('created_at');
            $table->dateTime('updated_at')->nullable();
            $table->text('content')->nullable();

            $table->index('quiz_id', 'idx_answer_quiz');
            $table->index('question_id', 'idx_answer_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_answer');
    }
};
