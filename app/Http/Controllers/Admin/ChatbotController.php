<?php

namespace App\Http\Controllers\Admin;

use App\Ai\Agents\CustomerAssistantAgent;
use App\Components\CommonComponent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendChatMessageRequest;
use App\Repositories\Chatbot\ChatbotInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Ai\Files\StoredDocument;
use Laravel\Ai\Files\StoredImage;
use Laravel\Ai\Streaming\Events\TextDelta;

class ChatbotController extends Controller
{
    protected ChatbotInterface $chatbotRepository;

    public function __construct(ChatbotInterface $chatbotRepository)
    {
        $this->chatbotRepository = $chatbotRepository;
    }

    /**
     * Get list of conversations for the current session or authenticated user.
     */
    public function getConversations()
    {
        $userId = Auth::id();
        $sessionConversations = session()->get('chatbot_conversations', []);

        $conversations = $this->chatbotRepository->getConversations($userId, $sessionConversations);

        return response()->json($conversations);
    }

    /**
     * Get messages in a conversation.
     */
    public function getMessages(string $id)
    {
        $userId = Auth::id();
        $sessionConversations = session()->get('chatbot_conversations', []);

        $conversation = $this->chatbotRepository->findConversationById($id);

        if (! $conversation) {
            return response()->json(['error' => 'Conversation not found.'], 404);
        }

        // Access check
        if ($conversation->user_id !== $userId && ! in_array($id, $sessionConversations)) {
            return response()->json(['error' => 'Access denied.'], 403);
        }

        $messages = $this->chatbotRepository->getMessagesByConversationId($id)
            ->map(function ($msg) {
                $meta = json_decode($msg->meta, true) ?: [];

                // Construct attachments array for the frontend
                $attachments = [];
                if (isset($meta['attachment_data']) && ! empty($meta['attachment_data'])) {
                    $attachments[] = $meta['attachment_data'];
                }

                return [
                    'id' => $msg->id,
                    'role' => $msg->role,
                    'content' => $meta['original_message'] ?? $msg->content,
                    'attachments' => $attachments,
                    'url_info' => $meta['url_info'] ?? null,
                    'created_at' => $msg->created_at,
                ];
            });

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message to the AI agent.
     */
    public function sendMessage(SendChatMessageRequest $request)
    {

        $conversationId = $request->input('conversation_id');
        $userMessageText = $request->input('message', '');
        $inputUrl = $request->input('url');
        $userId = Auth::id();

        // Check if there is anything to send
        if (empty($userMessageText) && ! $request->hasFile('file') && empty($inputUrl)) {
            return response()->json(['error' => 'Please type a message, upload a file, or provide a URL.'], 422);
        }

        // Find or create conversation
        if ($conversationId) {
            $allowedIds = session()->get('chatbot_conversations', []);
            $conversation = $this->chatbotRepository->findConversationById($conversationId);

            if (! $conversation || ($conversation->user_id !== $userId && ! in_array($conversationId, $allowedIds))) {
                return response()->json(['error' => 'Conversation not found or access denied.'], 403);
            }
        } else {
            // Create new conversation
            $title = $userMessageText ? Str::limit($userMessageText, 40) : ($inputUrl ? 'Scraped: '.parse_url($inputUrl, PHP_URL_HOST) : 'New Chat');
            $conversationId = $this->chatbotRepository->createConversation($userId, $title);

            if (! $userId) {
                $sessionConversations = session()->get('chatbot_conversations', []);
                $sessionConversations[] = $conversationId;
                session()->put('chatbot_conversations', $sessionConversations);
            }
        }

        // Process File Upload
        $attachments = [];
        $attachmentData = [];
        $extractedText = null;
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getClientMimeType();
            $ext = $uploadedFile->getClientOriginalExtension();

            // Store on public disk using CommonComponent
            $fileName = CommonComponent::uploadFileName($ext);
            $path = CommonComponent::uploadFile('chatbot', $uploadedFile, $fileName);

            $isImage = str_contains($mimeType, 'image/');
            $isPdf = str_contains($mimeType, 'pdf') || strtolower($ext) === 'pdf';

            // Only pass as API attachment if supported by Gemini (image or pdf)
            if ($isImage) {
                $attachments[] = (new StoredImage($path, 'public'))->as($originalName)->withMimeType($mimeType);
            } elseif ($isPdf) {
                $attachments[] = (new StoredDocument($path, 'public'))->as($originalName)->withMimeType($mimeType);
            } else {
                // For other files (docx, xlsx, txt...), extract text and append to prompt context
                $fullPath = Storage::disk('public')->path($path);
                $extractedText = CommonComponent::extractTextFromFile($fullPath, $ext);
            }

            $attachmentData = [
                'name' => $originalName,
                'path' => CommonComponent::getFullUrl($path),
                'mime' => $mimeType,
                'is_image' => $isImage,
            ];
        }

        // Process URL
        $urlContent = null;
        $urlInfo = null;
        if ($inputUrl) {
            $urlContent = $this->scrapeUrl($inputUrl);
            $urlInfo = [
                'url' => $inputUrl,
                'scraped' => ! is_null($urlContent),
            ];
        }

        // Build composite prompt for Gemini agent
        $promptText = $userMessageText ?: 'Please analyze the attached context/document.';
        if ($urlContent) {
            $promptText .= "\n\n[Website Content Reference from {$inputUrl}]:\n".$urlContent;
        }
        if (! empty($extractedText)) {
            $promptText .= "\n\n[Uploaded Document Content from {$attachmentData['name']}]:\n".$extractedText;
        }
        if (! empty($attachmentData)) {
            $promptText .= "\n\n[Uploaded File Information: path = {$attachmentData['path']}, name = {$attachmentData['name']}, is_image = ".($attachmentData['is_image'] ? 'true' : 'false').']';
        }

        // Invoke agent
        try {
            $agent = new CustomerAssistantAgent;

            // Associate user to agent
            if ($userId) {
                $agent->continue($conversationId, (object) ['id' => $userId]);
            } else {
                $agent->continue($conversationId, (object) ['id' => 0]); // dummy guest id
            }

            // Run Gemini
            $agent->prompt($promptText, $attachments);

            // Update title if it was a default "New Chat" or empty
            $conversation = $this->chatbotRepository->findConversationById($conversationId);
            if ($conversation && ($conversation->title === 'New Chat' || empty($conversation->title))) {
                $newTitle = $userMessageText ? Str::limit($userMessageText, 45) : ($inputUrl ? 'Scraped: '.parse_url($inputUrl, PHP_URL_HOST) : 'New Chat');
                $this->chatbotRepository->updateConversationTitle($conversationId, $newTitle);
            }

            // Enrich the user message record's meta field with clean data for the UI
            $userMsg = $this->chatbotRepository->getLatestUserMessage($conversationId);

            if ($userMsg) {
                $meta = json_decode($userMsg->meta, true) ?: [];
                $meta['original_message'] = $userMessageText ?: ($attachmentData ? 'Sent attachment: '.$attachmentData['name'] : 'Referenced website');
                $meta['url_info'] = $urlInfo;
                $meta['attachment_data'] = $attachmentData;
                $this->chatbotRepository->updateMessageMeta($userMsg->id, $meta);
            }

            return response()->json([
                'success' => true,
                'conversation_id' => $conversationId,
            ]);

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('Chatbot agent error: '.$e->getMessage()."\n".$e->getTraceAsString());

            return response()->json(['error' => 'An error occurred while communicating with Gemini: '.$e->getMessage()], 500);
        }
    }

    /**
     * Stream a message response via Server-Sent Events.
     * AI trả về từng chunk thì frontend nhận được ngay.
     */
    public function streamMessage(SendChatMessageRequest $request)
    {

        $conversationId = $request->input('conversation_id');
        $userMessageText = $request->input('message', '');
        $inputUrl = $request->input('url');
        $userId = Auth::id();

        if (empty($userMessageText) && ! $request->hasFile('file') && empty($inputUrl)) {
            return response()->json(['error' => 'Please type a message, upload a file, or provide a URL.'], 422);
        }

        // ── Find or create conversation ──────────────────────────────────────
        if ($conversationId) {
            $allowedIds = session()->get('chatbot_conversations', []);
            $conversation = $this->chatbotRepository->findConversationById($conversationId);

            if (! $conversation || ($conversation->user_id !== $userId && ! in_array($conversationId, $allowedIds))) {
                return response()->json(['error' => 'Conversation not found or access denied.'], 403);
            }
        } else {
            $title = $userMessageText
                ? Str::limit($userMessageText, 40)
                : ($inputUrl ? 'Scraped: '.parse_url($inputUrl, PHP_URL_HOST) : 'New Chat');
            $conversationId = $this->chatbotRepository->createConversation($userId, $title);

            if (! $userId) {
                $sessionConversations = session()->get('chatbot_conversations', []);
                $sessionConversations[] = $conversationId;
                session()->put('chatbot_conversations', $sessionConversations);
            }
        }

        // ── File upload ──────────────────────────────────────────────────────
        $attachments = [];
        $attachmentData = [];
        $extractedText = null;
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getClientMimeType();
            $ext = $uploadedFile->getClientOriginalExtension();
            $fileName = CommonComponent::uploadFileName($ext);
            $path = CommonComponent::uploadFile('chatbot', $uploadedFile, $fileName);

            $isImage = str_contains($mimeType, 'image/');
            $isPdf = str_contains($mimeType, 'pdf') || strtolower($ext) === 'pdf';

            // Only pass as API attachment if supported by Gemini (image or pdf)
            if ($isImage) {
                $attachments[] = (new StoredImage($path, 'public'))->as($originalName)->withMimeType($mimeType);
            } elseif ($isPdf) {
                $attachments[] = (new StoredDocument($path, 'public'))->as($originalName)->withMimeType($mimeType);
            } else {
                // For other files (docx, xlsx, txt...), extract text and append to prompt context
                $fullPath = Storage::disk('public')->path($path);
                $extractedText = CommonComponent::extractTextFromFile($fullPath, $ext);
            }

            $attachmentData = [
                'name' => $originalName,
                'path' => CommonComponent::getFullUrl($path),
                'mime' => $mimeType,
                'is_image' => $isImage,
            ];
        }

        // ── URL scraping ─────────────────────────────────────────────────────
        $urlContent = null;
        $urlInfo = null;
        if ($inputUrl) {
            $urlContent = $this->scrapeUrl($inputUrl);
            $urlInfo = ['url' => $inputUrl, 'scraped' => ! is_null($urlContent)];
        }

        // ── Build prompt ─────────────────────────────────────────────────────
        $promptText = $userMessageText ?: 'Please analyze the attached context/document.';
        if ($urlContent) {
            $promptText .= "\n\n[Website Content Reference from {$inputUrl}]:\n".$urlContent;
        }
        if (! empty($extractedText)) {
            $promptText .= "\n\n[Uploaded Document Content from {$attachmentData['name']}]:\n".$extractedText;
        }
        if (! empty($attachmentData)) {
            $promptText .= "\n\n[Uploaded File Information: path = {$attachmentData['path']}, name = {$attachmentData['name']}, is_image = ".($attachmentData['is_image'] ? 'true' : 'false').']';
        }

        // ── Capture variables needed inside the closure ───────────────────────
        $repo = $this->chatbotRepository;
        $capturedConvId = $conversationId;
        $capturedUserId = $userId;
        $capturedUserMsg = $userMessageText;
        $capturedUrlInfo = $urlInfo;
        $capturedAttData = $attachmentData;
        $capturedInputUrl = $inputUrl;

        // ── Stream via Laravel AI SDK ────────────────────────────────────────
        try {
            $agent = new CustomerAssistantAgent;

            if ($userId) {
                $agent->continue($conversationId, (object) ['id' => $userId]);
            } else {
                $agent->continue($conversationId, (object) ['id' => 0]);
            }

            $streamable = $agent->stream($promptText, $attachments);

            // After the stream completes, update DB meta
            $streamable->then(function () use (
                $repo, $capturedConvId,
                $capturedUserMsg, $capturedUrlInfo, $capturedAttData, $capturedInputUrl
            ) {
                // Update conversation title if it's still generic
                $conv = $repo->findConversationById($capturedConvId);
                if ($conv && ($conv->title === 'New Chat' || empty($conv->title))) {
                    $newTitle = $capturedUserMsg
                        ? Str::limit($capturedUserMsg, 45)
                        : ($capturedInputUrl ? 'Scraped: '.parse_url($capturedInputUrl, PHP_URL_HOST) : 'New Chat');
                    $repo->updateConversationTitle($capturedConvId, $newTitle);
                }

                // Enrich user message meta
                $userMsg = $repo->getLatestUserMessage($capturedConvId);
                if ($userMsg) {
                    $meta = json_decode($userMsg->meta, true) ?: [];
                    $meta['original_message'] = $capturedUserMsg
                        ?: ($capturedAttData ? 'Sent attachment: '.$capturedAttData['name'] : 'Referenced website');
                    $meta['url_info'] = $capturedUrlInfo;
                    $meta['attachment_data'] = $capturedAttData;
                    $repo->updateMessageMeta($userMsg->id, $meta);
                }
            });

            // Return SSE streamed response.
            // Each TextDelta event is sent as: data: {"type":"text_delta","delta":"..."}\n\n
            // At the end we send: data: {"type":"done","conversation_id":"..."}\n\n
            return response()->stream(function () use ($streamable, $capturedConvId) {
                foreach ($streamable as $event) {
                    if ($event instanceof TextDelta) {
                        $payload = json_encode([
                            'type' => 'text_delta',
                            'delta' => $event->delta,
                        ]);
                        echo "data: {$payload}\n\n";
                        ob_flush();
                        flush();
                    }
                }

                // Stream ended – send conversation_id so frontend can update state
                $done = json_encode([
                    'type' => 'done',
                    'conversation_id' => $capturedConvId,
                ]);
                echo "data: {$done}\n\n";
                ob_flush();
                flush();
            }, 200, [
                'Content-Type' => 'text/event-stream',
                'Cache-Control' => 'no-cache, no-transform',
                'X-Accel-Buffering' => 'no',   // Disable nginx buffering
                'Connection' => 'keep-alive',
            ]);

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('Chatbot stream error: '.$e->getMessage()."\n".$e->getTraceAsString());

            // Return SSE error event so frontend can handle gracefully
            return response()->stream(function () use ($e) {
                $payload = json_encode(['type' => 'error', 'message' => $e->getMessage()]);
                echo "data: {$payload}\n\n";
                ob_flush();
                flush();
            }, 200, ['Content-Type' => 'text/event-stream', 'Cache-Control' => 'no-cache']);
        }
    }

    /**
     * Delete a conversation.
     */
    public function deleteConversation(string $id)
    {
        $userId = Auth::id();
        $sessionConversations = session()->get('chatbot_conversations', []);

        $conversation = $this->chatbotRepository->findConversationById($id);

        if (! $conversation) {
            return response()->json(['error' => 'Conversation not found.'], 404);
        }

        // Access check
        if ($conversation->user_id !== $userId && ! in_array($id, $sessionConversations)) {
            return response()->json(['error' => 'Access denied.'], 403);
        }

        // Delete using repository
        $this->chatbotRepository->deleteConversation($id);

        // Remove from session if present
        if (in_array($id, $sessionConversations)) {
            $sessionConversations = array_values(array_diff($sessionConversations, [$id]));
            session()->put('chatbot_conversations', $sessionConversations);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Scrape simple text content from external web URLs.
     */
    private function scrapeUrl(string $url): ?string
    {
        try {
            $response = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36',
                ])
                ->get($url);

            if ($response->successful()) {
                $html = $response->body();

                // Strip script, style, head, header, footer tags to keep visible body text
                $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
                $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
                $html = preg_replace('/<head\b[^>]*>(.*?)<\/head>/is', '', $html);
                $html = preg_replace('/<header\b[^>]*>(.*?)<\/header>/is', '', $html);
                $html = preg_replace('/<footer\b[^>]*>(.*?)<\/footer>/is', '', $html);

                $text = strip_tags($html);
                $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

                // Normalize spacing
                $text = preg_replace('/[ \t]+/', ' ', $text);
                $text = preg_replace('/\n\s*\n+/', "\n", $text);
                $text = trim($text);

                // Limit length
                return substr($text, 0, 8000);
            }
        } catch (\Throwable $e) {
            Log::channel('chatbot')->error("Failed to scrape URL: {$url}. Error: ".$e->getMessage());
        }

        return null;
    }
}
