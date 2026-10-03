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
            $table->foreignId('takeId')->constrained('take')->onDelete('cascade');
            $table->foreignId('questionId')->constrained('quiz_question')->onDelete('cascade');
            $table->foreignId('answerId')->constrained('quiz_answer')->onDelete('cascade');
            $table->boolean('active')->default(false);
            $table->dateTime('createdAt');
            $table->dateTime('updatedAt')->nullable();
            $table->text('content')->nullable();

            $table->index('takeId', 'idx_answer_take');
            $table->index('questionId', 'idx_tanswer_question');
            $table->index('answerId', 'idx_tanswer_answer');
            $table->unique(['takeId', 'questionId'], 'uq_take_answer_take_question');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('take_answer');
    }
};
