<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hostId')->constrained('users')->onDelete('cascade');
            $table->string('title', 75);
            $table->string('metaTitle', 100)->nullable();
            $table->string('slug', 100);
            $table->tinyText('summary')->nullable();
            $table->smallInteger('type')->default(0);
            $table->smallInteger('score')->default(0);
            $table->boolean('published')->default(false);
            $table->dateTime('createdAt');
            $table->dateTime('updatedAt')->nullable();
            $table->dateTime('publishedAt')->nullable();
            $table->dateTime('startsAt')->nullable();
            $table->dateTime('endsAt')->nullable();
            $table->text('content')->nullable();

            $table->unique('slug', 'uq_slug');
            $table->index('hostId', 'idx_quiz_host');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};