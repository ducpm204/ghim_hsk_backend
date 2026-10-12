<?php

namespace App\Http\Controllers\Admin;

use App\Ai\Agents\CompanyAssistantAgent;
use App\Ai\Storage\CompanyConversationStore;
use App\Components\CommonComponent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendCompanyChatMessageRequest;
use App\Models\CompanyConversationMessage;
use App\Models\CompanyFileChunk;
use App\Repositories\Company\CompanyRepositoryInterface;
use App\Repositories\CompanyChatbot\CompanyChatbotRepositoryInterface;
use App\Repositories\CompanyFile\CompanyFileRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Ai\Contracts\ConversationStore;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Files\StoredImage;
use Laravel\Ai\Streaming\Events\TextDelta;

class CompanyChatbotController extends Controller
{
    protected CompanyRepositoryInterface $companyRepository;

    protected CompanyFileRepositoryInterface $companyFileRepository;

    protected CompanyChatbotRepositoryInterface $companyChatbotRepository;

    public function __construct(
        CompanyRepositoryInterface $companyRepository,
        CompanyFileRepositoryInterface $companyFileRepository,
        CompanyChatbotRepositoryInterface $companyChatbotRepository
    ) {
        $this->companyRepository = $companyRepository;
        $this->companyFileRepository = $companyFileRepository;
        $this->companyChatbotRepository = $companyChatbotRepository;
    }

    /**
     * Display the dedicated company chatbot view.
     */
    public function index()
    {
        $companies = $this->companyRepository->all();

        return Inertia::render('Admin/CompanyChatbot/Index', [
            'companies' => $companies,
        ]);
    }

    /**
     * Get list of conversations for a given company.
     */
    public function getConversations(int $companyId)
    {
        $userId = Auth::id();
        $sessionConversations = session()->get('company_conversations', []);

        $conversations = $this->companyChatbotRepository->getConversations($userId, $companyId, $sessionConversations);

        return response()->json($conversations);
    }

    /**
     * Get messages in a conversation.
     */
    public function getMessages(string $id)
    {
        $userId = Auth::id();
        $sessionConversations = session()->get('company_conversations', []);

        $conversation = $this->companyChatbotRepository->findConversationById($id);

        if (! $conversation) {
            return response()->json(['error' => 'Conversation not found.'], 404);
        }

        // Access check
        if ($conversation->user_id !== $userId && ! in_array($id, $sessionConversations)) {
            return response()->json(['error' => 'Access denied.'], 403);
        }

        $messages = $this->companyChatbotRepository->getMessagesByConversationId($id)
            ->map(function ($msg) {
                // Return clean payload for the UI matching Chatbot.tsx format
                return [
                    'id' => $msg->id,
                    'role' => $msg->role,
                    'content' => $msg->content,
                    'attachments' => $msg->attachments ?: [],
                    'meta' => $msg->meta ?: [],
                    'created_at' => $msg->created_at,
                ];
            });

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    /**
     * Send message (sync fallback).
     */
    public function sendMessage(SendCompanyChatMessageRequest $request)
    {
        $companyId = (int) $request->input('company_id');
        $conversationId = $request->input('conversation_id');
        $userMessageText = $request->input('message', '');
        $userId = Auth::id();

        $company = $this->companyRepository->find($companyId);
        if (! $company) {
            return response()->json(['error' => 'Company not found.'], 404);
        }

        // Setup company ID dynamically for the store
        CompanyConversationStore::$activeCompanyId = $companyId;
        app()->instance(ConversationStore::class, new CompanyConversationStore);

        // Find or create conversation
        if ($conversationId) {
            $allowedIds = session()->get('company_conversations', []);
            $conversation = $this->companyChatbotRepository->findConversationById($conversationId);

            if (! $conversation || ($conversation->user_id !== $userId && ! in_array($conversationId, $allowedIds))) {
                return response()->json(['error' => 'Conversation not found or access denied.'], 403);
            }
        } else {
            $title = $userMessageText ? Str::limit($userMessageText, 40) : 'New Chat';
            $conversationId = $this->companyChatbotRepository->createConversation($companyId, $userId, $title);

            if (! $userId) {
                $sessionConversations = session()->get('company_conversations', []);
                $sessionConversations[] = $conversationId;
                session()->put('company_conversations', $sessionConversations);
            }
        }

        // Gather company reference files (images are passed natively)
        $companyFiles = $this->companyFileRepository->getFilesByCompany($companyId);

        $attachments = [];
        foreach ($companyFiles as $file) {
            $mime = strtolower($file->mime_type);
            $ext = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
            $isImage = str_contains($mime, 'image/') || in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif']);

            if ($isImage) {
                $attachments[] = (new StoredImage($file->path, 'public'))->as($file->name)->withMimeType($file->mime_type);
            }
        }

        // Similarity search context retrieval
        $extractedTextContext = '';
        try {
            $userEmbeddingResponse = Embeddings::for([$userMessageText])->generate();
            $userEmbedding = $userEmbeddingResponse->first();

            $chunks = CompanyFileChunk::where('company_id', $companyId)->get();

            if ($chunks->isNotEmpty()) {
                $scoredChunks = [];
                foreach ($chunks as $chunk) {
                    $score = $this->cosineSimilarity($userEmbedding, $chunk->embedding);
                    $scoredChunks[] = [
                        'chunk' => $chunk,
                        'score' => $score,
                    ];
                }

                usort($scoredChunks, function ($a, $b) {
                    return $b['score'] <=> $a['score'];
                });

                $topChunks = array_slice($scoredChunks, 0, 5);

                foreach ($topChunks as $item) {
                    $chunk = $item['chunk'];
                    $fileName = $chunk->companyFile ? $chunk->companyFile->name : 'Unknown File';
                    $extractedTextContext .= "\n\n[Document: {$fileName}]\n".$chunk->chunk_text;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Retrieval similarity search failed: '.$e->getMessage());
        }

        $promptText = $userMessageText;
        if (! empty($extractedTextContext)) {
            $promptText .= "\n\n[Reference Company Documents Context]:".$extractedTextContext;
        }

        try {
            $agent = new CompanyAssistantAgent;
            $agent->setCompanyContext($company->name);

            if ($userId) {
                $agent->continue($conversationId, (object) ['id' => $userId]);
            } else {
                $agent->continue($conversationId, (object) ['id' => 0]);
            }

            $response = $agent->prompt($promptText, $attachments);

            // Update title if needed
            $conversation = $this->companyChatbotRepository->findConversationById($conversationId);
            if ($conversation && ($conversation->title === 'New Chat' || empty($conversation->title))) {
                $newTitle = $userMessageText ? Str::limit($userMessageText, 45) : 'New Chat';
                $this->companyChatbotRepository->updateConversationTitle($conversationId, $newTitle);
            }

            // Parse response for document references
            $this->parseAndAttachReferences($conversationId, $response->text, $companyFiles);

            return response()->json([
                'success' => true,
                'conversation_id' => $conversationId,
            ]);

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('Company chatbot error: '.$e->getMessage()."\n".$e->getTraceAsString());

            return response()->json(['error' => 'An error occurred: '.$e->getMessage()], 500);
        }
    }

    /**
     * Stream message response chunk-by-chunk using SSE.
     */
    public function streamMessage(SendCompanyChatMessageRequest $request)
    {
        $companyId = (int) $request->input('company_id');
        $conversationId = $request->input('conversation_id');
        $userMessageText = $request->input('message', '');
        $userId = Auth::id();

        $company = $this->companyRepository->find($companyId);
        if (! $company) {
            return response()->json(['error' => 'Company not found.'], 404);
        }

        // Setup company ID dynamically for the store
        CompanyConversationStore::$activeCompanyId = $companyId;
        app()->instance(ConversationStore::class, new CompanyConversationStore);

        // Find or create conversation
        if ($conversationId) {
            $allowedIds = session()->get('company_conversations', []);
            $conversation = $this->companyChatbotRepository->findConversationById($conversationId);

            if (! $conversation || ($conversation->user_id !== $userId && ! in_array($conversationId, $allowedIds))) {
                return response()->json(['error' => 'Conversation not found or access denied.'], 403);
            }
        } else {
            $title = $userMessageText ? Str::limit($userMessageText, 40) : 'New Chat';
            $conversationId = $this->companyChatbotRepository->createConversation($companyId, $userId, $title);

            if (! $userId) {
                $sessionConversations = session()->get('company_conversations', []);
                $sessionConversations[] = $conversationId;
                session()->put('company_conversations', $sessionConversations);
            }
        }

        // Gather company reference files (images are passed natively)
        $companyFiles = $this->companyFileRepository->getFilesByCompany($companyId);

        $attachments = [];
        foreach ($companyFiles as $file) {
            $mime = strtolower($file->mime_type);
            $ext = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
            $isImage = str_contains($mime, 'image/') || in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif']);

            if ($isImage) {
                $attachments[] = (new StoredImage($file->path, 'public'))->as($file->name)->withMimeType($file->mime_type);
            }
        }

        // Similarity search context retrieval
        $extractedTextContext = '';
        try {
            $userEmbeddingResponse = Embeddings::for([$userMessageText])->generate();
            $userEmbedding = $userEmbeddingResponse->first();

            $chunks = CompanyFileChunk::where('company_id', $companyId)->get();

            if ($chunks->isNotEmpty()) {
                $scoredChunks = [];
                foreach ($chunks as $chunk) {
                    $score = $this->cosineSimilarity($userEmbedding, $chunk->embedding);
                    $scoredChunks[] = [
                        'chunk' => $chunk,
                        'score' => $score,
                    ];
                }

                usort($scoredChunks, function ($a, $b) {
                    return $b['score'] <=> $a['score'];
                });

                $topChunks = array_slice($scoredChunks, 0, 5);

                foreach ($topChunks as $item) {
                    $chunk = $item['chunk'];
                    $fileName = $chunk->companyFile ? $chunk->companyFile->name : 'Unknown File';
                    $extractedTextContext .= "\n\n[Document: {$fileName}]\n".$chunk->chunk_text;
                }
            }
        } catch (\Throwable $e) {
            Log::error('Retrieval similarity search failed: '.$e->getMessage());
        }

        $promptText = $userMessageText;
        if (! empty($extractedTextContext)) {
            $promptText .= "\n\n[Reference Company Documents Context]:".$extractedTextContext;
        }

        // Captured variables
        $repo = $this->companyChatbotRepository;
        $capturedConvId = $conversationId;
        $capturedUserMsg = $userMessageText;

        try {
            $agent = new CompanyAssistantAgent;
            $agent->setCompanyContext($company->name);

            if ($userId) {
                $agent->continue($conversationId, (object) ['id' => $userId]);
            } else {
                $agent->continue($conversationId, (object) ['id' => 0]);
            }

            $streamable = $agent->stream($promptText, $attachments);

            // After completion hook
            $streamable->then(function ($response) use ($repo, $capturedConvId, $capturedUserMsg, $companyFiles) {
                // Update title
                $conv = $repo->findConversationById($capturedConvId);
                if ($conv && ($conv->title === 'New Chat' || empty($conv->title))) {
                    $newTitle = $capturedUserMsg ? Str::limit($capturedUserMsg, 45) : 'New Chat';
                    $repo->updateConversationTitle($capturedConvId, $newTitle);
                }

                // Parse and attach references
                $this->parseAndAttachReferences($capturedConvId, $response->text, $companyFiles);
            });

            // Return SSE stream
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
                'X-Accel-Buffering' => 'no',
                'Connection' => 'keep-alive',
            ]);

        } catch (\Throwable $e) {
            Log::channel('chatbot')->error('Company chatbot stream error: '.$e->getMessage()."\n".$e->getTraceAsString());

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
        $sessionConversations = session()->get('company_conversations', []);

        $conversation = $this->companyChatbotRepository->findConversationById($id);

        if (! $conversation) {
            return response()->json(['error' => 'Conversation not found.'], 404);
        }

        if ($conversation->user_id !== $userId && ! in_array($id, $sessionConversations)) {
            return response()->json(['error' => 'Access denied.'], 403);
        }

        $this->companyChatbotRepository->deleteConversation($id);

        if (in_array($id, $sessionConversations)) {
            $sessionConversations = array_values(array_diff($sessionConversations, [$id]));
            session()->put('company_conversations', $sessionConversations);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Parse reference file names from agent response text and save them as attachments.
     */
    protected function parseAndAttachReferences(string $conversationId, string $responseText, $companyFiles): void
    {
        // Try to match [References: file1.pdf, file2.docx]
        if (preg_match('/\[References:\s*(.*?)\]/i', $responseText, $matches)) {
            $fileListStr = $matches[1];
            // Split by comma
            $fileNames = array_map('trim', explode(',', $fileListStr));

            $attachments = [];
            foreach ($fileNames as $fileName) {
                // Find matching file in company files
                $foundFile = $companyFiles->first(function ($file) use ($fileName) {
                    return strtolower($file->name) === strtolower($fileName);
                });

                if ($foundFile) {
                    $mime = strtolower($foundFile->mime_type);
                    $ext = strtolower(pathinfo($foundFile->name, PATHINFO_EXTENSION));
                    $isImage = str_contains($mime, 'image/') || in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif']);

                    $attachments[] = [
                        'name' => $foundFile->name,
                        'path' => CommonComponent::getFullUrl($foundFile->path),
                        'mime' => $foundFile->mime_type,
                        'is_image' => $isImage,
                    ];
                }
            }

            // Find latest assistant message in DB and update its attachments column
            $latestAssistantMsg = CompanyConversationMessage::where('conversation_id', $conversationId)
                ->where('role', 'assistant')
                ->orderBy('created_at', 'desc')
                ->first();

            if ($latestAssistantMsg && ! empty($attachments)) {
                $latestAssistantMsg->update([
                    'attachments' => $attachments,
                ]);
            }
        }
    }

    /**
     * Compute cosine similarity (dot product of unit vectors).
     */
    protected function cosineSimilarity(array $vec1, array $vec2): float
    {
        $dotProduct = 0.0;
        $count = count($vec1);
        for ($i = 0; $i < $count; $i++) {
            $dotProduct += ($vec1[$i] * ($vec2[$i] ?? 0.0));
        }

        return $dotProduct;
    }
}
