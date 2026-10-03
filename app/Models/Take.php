<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Take extends Model
{
    use HasFactory;

    protected $table = 'take';

    public const CREATED_AT = 'createdAt';

    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'userId',
        'quizId',
        'status',
        'score',
        'published',
        'createdAt',
        'updatedAt',
        'startedAt',
        'finishedAt',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'score' => 'integer',
            'published' => 'boolean',
            'createdAt' => 'datetime',
            'updatedAt' => 'datetime',
            'startedAt' => 'datetime',
            'finishedAt' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quizId');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(TakeAnswer::class, 'takeId');
    }
}
