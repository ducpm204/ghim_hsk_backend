<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuizMeta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quiz_meta';

    public $timestamps = false;

    protected $fillable = [
        'quiz_id',
        'key',
        'content',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
