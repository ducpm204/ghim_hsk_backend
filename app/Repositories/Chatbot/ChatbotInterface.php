<?php

namespace App\Repositories\Chatbot;

use Illuminate\Support\Collection;

interface ChatbotInterface
{
    /**
     * Get list of conversations for a user or a list of session IDs.
     */
    public function getConversations(?int $userId, array $sessionConversations): Collection;

    /**
     * Get conversation details by ID.
     */
    public function findConversationById(string $id): ?object;

    /**
     * Create a new conversation.
     */
    public function createConversation(?int $userId, string $title): string;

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
     * Update a message's meta column.
     */
    public function updateMessageMeta(string $id, array $meta): bool;

    /**
     * Delete a conversation and all its messages.
     */
    public function deleteConversation(string $id): bool;
}
