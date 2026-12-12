<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dialogue_lessons', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('topic_id')->nullable()->constrained('topics')->nullOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('title');
            $table->text('description');
            $table->string('hsk_version', 20);
            $table->unsignedTinyInteger('hsk_level');
            $table->string('language', 20)->default('zh-CN');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->json('learning_objectives');
            $table->string('content_origin', 30)->default('original');
            $table->string('source_name');
            $table->text('source_url')->nullable();
            $table->string('content_license', 50);
            $table->boolean('published')->default(false);
            $table->string('audio_disk', 50)->default('public');
            $table->string('audio_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['published', 'hsk_version', 'hsk_level', 'sort_order'], 'dialogue_lessons_browse_index');
        });

        Schema::create('dialogue_speakers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained('dialogue_lessons')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name', 100);
            $table->string('role_vi', 100);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('voice_name', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['lesson_id', 'code']);
            $table->unique(['lesson_id', 'id']);
        });

        Schema::create('dialogue_lines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained('dialogue_lessons')->cascadeOnDelete();
            $table->foreignId('speaker_id');
            $table->unsignedSmallInteger('position');
            $table->text('text');
            $table->text('pinyin');
            $table->text('translation_vi');
            $table->text('pronunciation_note_vi')->nullable();
            $table->string('audio_disk', 50)->default('public');
            $table->string('audio_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['lesson_id', 'position']);
            $table->foreign(['lesson_id', 'speaker_id'])
                ->references(['lesson_id', 'id'])->on('dialogue_speakers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dialogue_lines');
        Schema::dropIfExists('dialogue_speakers');
        Schema::dropIfExists('dialogue_lessons');
    }
};
