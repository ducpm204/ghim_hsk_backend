<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAnswer extends Model
{
    use HasFactory;

    protected $table = 'quiz_answer';

    public const CREATED_AT = 'createdAt';

    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'quizId',
        'questionId',
        'active',
        'correct',
        'createdAt',
        'updatedAt',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'correct' => 'boolean',
            'createdAt' => 'datetime',
            'updatedAt' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quizId');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'questionId');
    }

    public function takeAnswers(): HasMany
    {
        return $this->hasMany(TakeAnswer::class, 'answerId');
    }
}
