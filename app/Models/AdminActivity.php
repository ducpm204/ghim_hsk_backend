<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminActivity extends Model
{
    protected $fillable = ['admin_id', 'action', 'subject_type', 'subject_id', 'description'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class)->withTrashed();
    }

    public static function record(string $action, Model $subject): void
    {
        if (! auth('admin')->check()) {
            return;
        }
        static::create([
            'admin_id' => auth('admin')->id(),
            'action' => $action,
            'subject_type' => strtolower(class_basename($subject)),
            'subject_id' => $subject->getKey(),
            'description' => mb_substr($subject->getAttribute('title') ?? $subject->getAttribute('user_name') ?? $subject->getAttribute('name') ?? '', 0, 255),
        ]);
    }
}
