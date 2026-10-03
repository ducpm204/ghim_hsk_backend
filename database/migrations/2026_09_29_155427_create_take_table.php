<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('take', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('userId')->constrained('users')->onDelete('cascade');
            $table->foreignId('quizId')->constrained('quiz')->onDelete('cascade');
            $table->smallInteger('status')->default(0);
            $table->smallInteger('score')->default(0);
            $table->boolean('published')->default(false);
            $table->dateTime('createdAt');
            $table->dateTime('updatedAt')->nullable();
            $table->dateTime('startedAt')->nullable();
            $table->dateTime('finishedAt')->nullable();
            $table->text('content')->nullable();

            $table->index('userId', 'idx_take_user');
            $table->index('quizId', 'idx_take_quiz');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('take');
    }
};
