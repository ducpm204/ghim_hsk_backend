<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TakeAnswer extends Model
{
    use HasFactory;

    protected $table = 'take_answer';

    public const CREATED_AT = 'createdAt';

    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'takeId',
        'questionId',
        'answerId',
        'active',
        'createdAt',
        'updatedAt',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'createdAt' => 'datetime',
            'updatedAt' => 'datetime',
        ];
    }

    public function take(): BelongsTo
    {
        return $this->belongsTo(Take::class, 'takeId');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'questionId');
    }

    public function answer(): BelongsTo
    {
        return $this->belongsTo(QuizAnswer::class, 'answerId');
    }
}
