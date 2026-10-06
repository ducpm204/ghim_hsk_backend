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
            $table->foreignId('host_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 75);
            $table->string('meta_title', 100)->nullable();
            $table->string('slug', 100);
            $table->tinyText('summary')->nullable();
            $table->smallInteger('type')->default(0);
            $table->smallInteger('score')->default(0);
            $table->boolean('published')->default(false);
            $table->dateTime('created_at');
            $table->dateTime('updated_at')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->text('content')->nullable();

            $table->unique('slug', 'uq_slug');
            $table->index('host_id', 'idx_quiz_host');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};
