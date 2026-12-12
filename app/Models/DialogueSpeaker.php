<?php

namespace App\Models;

use Database\Factories\DialogueSpeakerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DialogueSpeaker extends Model
{
    /** @use HasFactory<DialogueSpeakerFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['lesson_id', 'code', 'name', 'role_vi', 'sort_order', 'voice_name'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(DialogueLesson::class, 'lesson_id')->withTrashed();
    }

    public function lines(): HasMany
    {
        return $this->hasMany(DialogueLine::class, 'speaker_id')->orderBy('position');
    }
}
