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
            $table->foreignId('host_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->string('title', 75);
            $table->string('meta_title', 100)->nullable();
            $table->string('slug', 100);
            $table->tinyText('summary')->nullable();
            $table->smallInteger('type')->default(0);
            $table->smallInteger('score')->default(0);
            $table->boolean('published')->default(false);
            $table->dateTime('published_at')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->timestamp('archived_at')->nullable()->index();
            $table->text('content')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('slug', 'uq_slug');
            $table->index('host_id', 'idx_quiz_host');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};
