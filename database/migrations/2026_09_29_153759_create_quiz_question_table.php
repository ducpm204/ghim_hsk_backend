<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_question', function (Blueprint $table): void {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('quiz_id')->constrained('quiz')->onDelete('cascade');
            $table->string('type', 50);
            $table->boolean('active')->default(false);
            $table->smallInteger('level')->default(0);
            $table->smallInteger('score')->default(0);
            $table->dateTime('created_at');
            $table->dateTime('updated_at')->nullable();
            $table->text('content')->nullable();

            $table->index('quiz_id', 'idx_question_quiz');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_question');
    }
};
