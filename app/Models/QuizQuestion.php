<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $table = 'quiz_question';

    public const CREATED_AT = 'createdAt';

    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'quizId',
        'type',
        'active',
        'level',
        'score',
        'createdAt',
        'updatedAt',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'level' => 'integer',
            'score' => 'integer',
            'createdAt' => 'datetime',
            'updatedAt' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quizId');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'questionId');
    }

    public function takeAnswers(): HasMany
    {
        return $this->hasMany(TakeAnswer::class, 'questionId');
    }
}
