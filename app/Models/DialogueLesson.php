<?php

namespace App\Models;

use Database\Factories\DialogueLessonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DialogueLesson extends Model
{
    /** @use HasFactory<DialogueLessonFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'topic_id', 'slug', 'title', 'description', 'hsk_version', 'hsk_level',
        'language', 'sort_order', 'learning_objectives', 'content_origin',
        'source_name', 'source_url', 'content_license', 'published', 'audio_disk', 'audio_path',
    ];

    protected function casts(): array
    {
        return [
            'hsk_level' => 'integer',
            'sort_order' => 'integer',
            'learning_objectives' => 'array',
            'published' => 'boolean',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class)->withTrashed();
    }

    public function speakers(): HasMany
    {
        return $this->hasMany(DialogueSpeaker::class, 'lesson_id')->orderBy('sort_order')->orderBy('id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(DialogueLine::class, 'lesson_id')->orderBy('position');
    }
}
