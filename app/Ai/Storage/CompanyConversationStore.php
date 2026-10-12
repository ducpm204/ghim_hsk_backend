<?php

namespace App\Ai\Storage;

use Illuminate\Support\Str;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Storage\DatabaseConversationStore;

class CompanyConversationStore extends DatabaseConversationStore
{
    public static ?int $activeCompanyId = null;

    protected function conversationsTable(): string
    {
        return 'company_conversations';
    }

    protected function messagesTable(): string
    {
        return 'company_conversation_messages';
    }

    public function storeConversation(string|int|null $userId, string $title): string
    {
        $conversationId = (string) Str::uuid7();
        $companyId = self::$activeCompanyId ?: request()->input('company_id');

        $this->table($this->conversationsTable())->insert([
            'id' => $conversationId,
            'company_id' => $companyId,
            'user_id' => $userId,
            'title' => $title,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $conversationId;
    }

    /**
     * Store a new user message for the given conversation and return its ID.
     * We strip the appended reference documents context from the stored content
     * so that the user's message bubble in the UI remains clean.
     */
    public function storeUserMessage(string $conversationId, string|int|null $userId, AgentPrompt $prompt): string
    {
        $originalPrompt = $prompt->prompt;
        $contextHeader = "\n\n[Reference Company Documents Context]:";

        if (str_contains($originalPrompt, $contextHeader)) {
            $parts = explode($contextHeader, $originalPrompt, 2);
            $originalPrompt = trim($parts[0]);
        }

        $messageId = (string) Str::uuid7();
        $now = now();

        $this->table($this->messagesTable())->insert([
            'id' => $messageId,
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'agent' => $prompt->agent::class,
            'role' => 'user',
            'content' => $originalPrompt,
            'attachments' => $prompt->attachments->toJson(),
            'tool_calls' => '[]',
            'tool_results' => '[]',
            'usage' => '[]',
            'meta' => '[]',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->touchConversation($conversationId, $now);

        return $messageId;
    }
}
