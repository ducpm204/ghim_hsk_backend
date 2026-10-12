<?php

namespace App\Repositories\Chatbot;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatbotRepository implements ChatbotInterface
{
    public function getConversations(?int $userId, array $sessionConversations): Collection
    {
        $query = DB::table('agent_conversations');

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
        return DB::table('agent_conversations')->where('id', $id)->first();
    }

    public function createConversation(?int $userId, string $title): string
    {
        $conversationId = (string) Str::uuid7();

        DB::table('agent_conversations')->insert([
            'id' => $conversationId,
            'user_id' => $userId,
            'title' => $title,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $conversationId;
    }

    public function updateConversationTitle(string $id, string $title): bool
    {
        return DB::table('agent_conversations')
            ->where('id', $id)
            ->update([
                'title' => $title,
                'updated_at' => now(),
            ]) > 0;
    }

    public function getMessagesByConversationId(string $id): Collection
    {
        return DB::table('agent_conversation_messages')
            ->where('conversation_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getLatestUserMessage(string $conversationId): ?object
    {
        return DB::table('agent_conversation_messages')
            ->where('conversation_id', $conversationId)
            ->where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public function updateMessageMeta(string $id, array $meta): bool
    {
        return DB::table('agent_conversation_messages')
            ->where('id', $id)
            ->update([
                'meta' => json_encode($meta),
            ]) > 0;
    }

    public function deleteConversation(string $id): bool
    {
        DB::table('agent_conversation_messages')->where('conversation_id', $id)->delete();
        return DB::table('agent_conversations')->where('id', $id)->delete() > 0;
    }
}
