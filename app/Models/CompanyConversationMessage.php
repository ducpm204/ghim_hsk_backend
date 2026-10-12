<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id', 'conversation_id', 'user_id', 'agent', 'role', 'content', 'attachments', 'tool_calls', 'tool_results', 'usage', 'meta'])]
class CompanyConversationMessage extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(CompanyConversation::class, 'conversation_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
            'tool_calls' => 'array',
            'tool_results' => 'array',
            'usage' => 'array',
            'meta' => 'array',
        ];
    }
}
