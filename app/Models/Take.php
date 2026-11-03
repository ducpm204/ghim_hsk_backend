<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Take extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'take';

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'status',
        'score',
        'published',
        'created_at',
        'updated_at',
        'started_at',
        'finished_at',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'score' => 'integer',
            'published' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id')->withTrashed();
    }

    public function answers(): HasMany
    {
        return $this->hasMany(TakeAnswer::class, 'take_id');
    }
}
