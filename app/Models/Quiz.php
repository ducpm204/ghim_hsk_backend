<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quiz';

    public const CREATED_AT = 'createdAt';

    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'hostId',
        'title',
        'metaTitle',
        'slug',
        'summary',
        'type',
        'score',
        'published',
        'createdAt',
        'updatedAt',
        'publishedAt',
        'startsAt',
        'endsAt',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'type' => 'integer',
            'score' => 'integer',
            'published' => 'boolean',
            'createdAt' => 'datetime',
            'updatedAt' => 'datetime',
            'publishedAt' => 'datetime',
            'startsAt' => 'datetime',
            'endsAt' => 'datetime',
        ];
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hostId');
    }

    public function metas(): HasMany
    {
        return $this->hasMany(QuizMeta::class, 'quizId');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class, 'quizId');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'quizId');
    }

    public function takes(): HasMany
    {
        return $this->hasMany(Take::class, 'quizId');
    }
}
