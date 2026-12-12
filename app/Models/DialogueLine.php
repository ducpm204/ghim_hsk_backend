<?php

namespace App\Models;

use Database\Factories\DialogueLineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DialogueLine extends Model
{
    /** @use HasFactory<DialogueLineFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lesson_id', 'speaker_id', 'position', 'text', 'pinyin', 'translation_vi',
        'pronunciation_note_vi', 'audio_disk', 'audio_path',
    ];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(DialogueLesson::class, 'lesson_id')->withTrashed();
    }

    public function speaker(): BelongsTo
    {
        return $this->belongsTo(DialogueSpeaker::class, 'speaker_id')->withTrashed();
    }
}
