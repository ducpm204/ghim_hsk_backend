<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('take_answer', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('take_id')->constrained('take')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('quiz_question')->onDelete('cascade');
            $table->foreignId('answer_id')->constrained('quiz_answer')->onDelete('cascade');
            $table->boolean('active')->default(false);
            $table->dateTime('created_at');
            $table->dateTime('updated_at')->nullable();
            $table->text('content')->nullable();

            $table->index('take_id', 'idx_answer_take');
            $table->index('question_id', 'idx_tanswer_question');
            $table->index('answer_id', 'idx_tanswer_answer');
            $table->unique(['take_id', 'question_id'], 'uq_take_answer_take_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('take_answer');
    }
};
