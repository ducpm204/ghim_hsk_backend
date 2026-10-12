<?php

namespace App\Repositories\CompanyChatbot;

use App\Models\CompanyConversation;
use App\Models\CompanyConversationMessage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CompanyChatbotRepository implements CompanyChatbotRepositoryInterface
{
    public function getConversations(?int $userId, int $companyId, array $sessionConversations): Collection
    {
        $query = CompanyConversation::where('company_id', $companyId);

        if ($userId) {
            $query->where(function ($q) use ($userId, $sessionConversations) {
                $q->where('user_id', $userId)
                    ->orWhereIn('id', $sessionConversations);
            });
        } else {
            if (empty($sessionConversations)) {
                return collect();
            }
            $query->whereIn('id', $sessionConversations);
        }

        return $query->orderBy('updated_at', 'desc')->get();
    }

    public function findConversationById(string $id): ?object
    {
        return CompanyConversation::find($id);
    }

    public function createConversation(int $companyId, ?int $userId, string $title): string
    {
        $conversationId = (string) Str::uuid7();

        CompanyConversation::create([
            'id' => $conversationId,
            'company_id' => $companyId,
            'user_id' => $userId,
            'title' => $title,
        ]);

        return $conversationId;
    }

    public function updateConversationTitle(string $id, string $title): bool
    {
        $conv = CompanyConversation::find($id);
        if (! $conv) {
            return false;
        }

        return $conv->update([
            'title' => $title,
        ]);
    }

    public function getMessagesByConversationId(string $id): Collection
    {
        return CompanyConversationMessage::where('conversation_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getLatestUserMessage(string $conversationId): ?object
    {
        return CompanyConversationMessage::where('conversation_id', $conversationId)
            ->where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public function createMessage(string $conversationId, ?int $userId, string $role, string $content, ?array $attachments = null, ?array $meta = null): object
    {
        $messageId = (string) Str::uuid7();

        $msg = CompanyConversationMessage::create([
            'id' => $messageId,
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'role' => $role,
            'content' => $content,
            'attachments' => $attachments ?: [],
            'meta' => $meta ?: [],
        ]);

        // Touch the conversation to update updated_at timestamp
        $conv = CompanyConversation::find($conversationId);
        if ($conv) {
            $conv->touch();
        }

        return $msg;
    }

    public function updateMessageMeta(string $id, array $meta): bool
    {
        $msg = CompanyConversationMessage::find($id);
        if (! $msg) {
            return false;
        }

        return $msg->update([
            'meta' => $meta,
        ]);
    }

    public function deleteConversation(string $id): bool
    {
        $conv = CompanyConversation::find($id);
        if (! $conv) {
            return false;
        }

        // Messages are deleted automatically due to cascade constraint in database,
        // but let's delete them explicitly or let database cascade handle it.
        return $conv->delete();
    }
}
