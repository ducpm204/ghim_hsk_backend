<?php

namespace App\Repositories\CompanyChatbot;

use Illuminate\Support\Collection;

interface CompanyChatbotRepositoryInterface
{
    /**
     * Get list of conversations for a user, company, or session IDs.
     */
    public function getConversations(?int $userId, int $companyId, array $sessionConversations): Collection;

    /**
     * Find conversation by ID.
     */
    public function findConversationById(string $id): ?object;

    /**
     * Create a new conversation.
     */
    public function createConversation(int $companyId, ?int $userId, string $title): string;

    /**
     * Update a conversation title.
     */
    public function updateConversationTitle(string $id, string $title): bool;

    /**
     * Get messages in a conversation.
     */
    public function getMessagesByConversationId(string $id): Collection;

    /**
     * Get the latest user message in a conversation.
     */
    public function getLatestUserMessage(string $conversationId): ?object;

    /**
     * Create a new message in a conversation.
     */
    public function createMessage(string $conversationId, ?int $userId, string $role, string $content, ?array $attachments = null, ?array $meta = null): object;

    /**
     * Update a message's meta column.
     */
    public function updateMessageMeta(string $id, array $meta): bool;

    /**
     * Delete a conversation and all its messages.
     */
    public function deleteConversation(string $id): bool;
}
