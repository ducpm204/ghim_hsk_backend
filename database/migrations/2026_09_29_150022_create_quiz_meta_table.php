<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_meta', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quizId')->constrained('quiz')->onDelete('cascade');
            $table->string('key', 50);
            $table->text('content')->nullable();

            $table->index('quizId', 'idx_meta_quiz');
            $table->unique(['quizId', 'key'], 'uq_quiz_meta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_meta');
    }
};
