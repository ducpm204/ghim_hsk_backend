import { usePage } from '@inertiajs/react';
import React, { useState, useEffect, useRef } from 'react';
import { useTranslation } from '@/utils/i18n';
import { conversations as conversationsRoute } from '@/routes/admin/chatbot';
import { messages as messagesRoute, stream as streamRoute, deleteMethod as deleteRoute } from '@/routes/admin/chatbot/conversations';

interface Message {
  id: string;
  role: 'user' | 'assistant';
  content: string;
  attachments?: Array<{
    name: string;
    path: string;
    mime: string;
    is_image: boolean;
  }>;
  url_info?: {
    url: string;
    scraped: boolean;
  } | null;
  created_at: string;
}

interface Conversation {
  id: string;
  title: string;
  created_at: string;
  updated_at: string;
}

export default function Chatbot() {
  const { t } = useTranslation();
  const { props } = usePage();
  const [isOpen, setIsOpen] = useState(false);
  const [showHistory, setShowHistory] = useState(false);
  const [conversations, setConversations] = useState<Conversation[]>([]);
  const [activeConversationId, setActiveConversationId] = useState<string | null>(null);
  const [messages, setMessages] = useState<Message[]>([]);
  const [inputText, setInputText] = useState('');
  const [inputUrl, setInputUrl] = useState('');
  const [selectedFile, setSelectedFile] = useState<File | null>(null);
  const [isLoading, setIsLoading] = useState(false);
  const [isUrlInputOpen, setIsUrlInputOpen] = useState(false);
  const [streamingContent, setStreamingContent] = useState<string>(''); // SSE streaming buffer

  const messagesEndRef = useRef<HTMLDivElement>(null);
  const fileInputRef = useRef<HTMLInputElement>(null);

  const fetchConversations = async () => {
    try {
      const response = await fetch(conversationsRoute.url(), {
        headers: {
          'Accept': 'application/json',
        }
      });

      if (response.ok) {
        const data = await response.json();
        setConversations(data);
      }
    } catch (err) {
      console.error('Error fetching conversations:', err);
    }
  };

  // Fetch conversations on load / user login change
  useEffect(() => {
    // eslint-disable-next-line react-hooks/set-state-in-effect
    fetchConversations();
  }, [props.auth?.user]);

  // Scroll to bottom when messages list changes
  useEffect(() => {
    if (messagesEndRef.current) {
      messagesEndRef.current.scrollIntoView({ behavior: 'smooth' });
    }
  }, [messages, isLoading]);

  const loadConversation = async (id: string) => {
    setIsLoading(true);
    setActiveConversationId(id);
    setShowHistory(false);

    try {
      const response = await fetch(messagesRoute.url(id), {
        headers: {
          'Accept': 'application/json',
        }
      });

      if (response.ok) {
        const data = await response.json();
        setMessages(data.messages || []);
      }
    } catch (err) {
      console.error('Error loading conversation:', err);
    } finally {
      setIsLoading(false);
    }
  };

  const startNewChat = () => {
    setActiveConversationId(null);
    setMessages([]);
    setShowHistory(false);
    setInputText('');
    setInputUrl('');
    setSelectedFile(null);
    setIsUrlInputOpen(false);
  };

  const handleDeleteConversation = async (id: string, e: React.MouseEvent) => {
    e.stopPropagation();

    if (!confirm(t('chatbot.deleteConfirm'))) {
      return;
    }

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const response = await fetch(deleteRoute.url(id), {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': csrfToken || '',
          'Accept': 'application/json',
        }
      });

      if (response.ok) {
        if (activeConversationId === id) {
          startNewChat();
        }

        fetchConversations();
      }
    } catch (err) {
      console.error('Error deleting conversation:', err);
    }
  };

  const handleSendMessage = async (e: React.FormEvent) => {
    e.preventDefault();

    if (isLoading) return;
    if (!inputText.trim() && !selectedFile && !inputUrl.trim()) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Build form data
    const formData = new FormData();
    formData.append('message', inputText);
    if (activeConversationId) formData.append('conversation_id', activeConversationId);
    if (selectedFile) formData.append('file', selectedFile);
    if (inputUrl) formData.append('url', inputUrl);

    // Optimistic user message
    const tempUserMessage: Message = {
      id: Date.now().toString(),
      role: 'user',
      content: inputText || (selectedFile ? `[Attachment: ${selectedFile.name}]` : `[Reference Website: ${inputUrl}]`),
      attachments: selectedFile ? [{
        name: selectedFile.name,
        path: URL.createObjectURL(selectedFile),
        mime: selectedFile.type,
        is_image: selectedFile.type.startsWith('image/')
      }] : [],
      url_info: inputUrl ? { url: inputUrl, scraped: true } : null,
      created_at: new Date().toISOString(),
    };

    setMessages(prev => [...prev, tempUserMessage]);
    setIsLoading(true);
    setStreamingContent('');
    setInputText('');
    setInputUrl('');
    setSelectedFile(null);
    setIsUrlInputOpen(false);

    let finalConversationId = activeConversationId;

    try {
      const response = await fetch(streamRoute.url(), {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken || '',
        },
        body: formData,
      });

      if (!response.ok || !response.body) {
        throw new Error(`HTTP error ${response.status}`);
      }

      const reader = response.body.getReader();
      const decoder = new TextDecoder();
      let buffer = '';
      let accumulated = '';

      // eslint-disable-next-line no-constant-condition
      while (true) {
        const { done, value } = await reader.read();
        if (done) break;

        buffer += decoder.decode(value, { stream: true });

        // Parse SSE lines: each event is "data: {...}\n\n"
        const lines = buffer.split('\n\n');
        buffer = lines.pop() ?? ''; // keep incomplete last chunk

        for (const line of lines) {
          const trimmed = line.trim();
          if (!trimmed.startsWith('data:')) continue;

          const jsonStr = trimmed.slice(5).trim();
          if (jsonStr === '[DONE]') break;

          try {
            const event = JSON.parse(jsonStr);

            if (event.type === 'text_delta') {
              accumulated += event.delta;
              setStreamingContent(accumulated);
            } else if (event.type === 'done') {
              finalConversationId = event.conversation_id;
              setActiveConversationId(event.conversation_id);
            } else if (event.type === 'error') {
              throw new Error(event.message);
            }
          } catch (parseErr) {
            // ignore malformed SSE lines
          }
        }
      }

      // Stream finished — reload messages from server for accurate state
      if (finalConversationId) {
        const msgResponse = await fetch(messagesRoute.url(finalConversationId), {
          headers: { 'Accept': 'application/json' },
        });
        if (msgResponse.ok) {
          const msgData = await msgResponse.json();
          setMessages(msgData.messages || []);
        }
        fetchConversations();
      }

    } catch (err) {
      console.error('Error streaming message:', err);
      alert(t('chatbot.error'));
    } finally {
      setIsLoading(false);
      setStreamingContent('');
    }
  };

  const triggerFileUpload = () => {
    fileInputRef.current?.click();
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    if (e.target.files && e.target.files[0]) {
      setSelectedFile(e.target.files[0]);
    }
  };

  // Inline markdown rendering implementation
  const renderInlineStyles = (text: string): React.ReactNode => {
    // Split bold (**text**), inline code (`code`), and markdown images (![alt](url))
    const parts = text.split(/(\*\*.*?\*\*|`.*?`|!\[.*?\]\(.*?\))/g);

    return parts.map((subPart, idx) => {
      if (subPart.startsWith('**') && subPart.endsWith('**')) {
        return <strong key={idx} className="font-semibold text-zinc-950 dark:text-zinc-50">{subPart.slice(2, -2)}</strong>;
      }

      if (subPart.startsWith('`') && subPart.endsWith('`')) {
        return (
          <code key={idx} className="rounded bg-zinc-200 px-1.5 py-0.5 font-mono text-xs font-medium text-zinc-800 dark:bg-zinc-850 dark:text-zinc-200">
            {subPart.slice(1, -1)}
          </code>
        );
      }

      if (subPart.startsWith('![') && subPart.includes('](')) {
        const altMatch = subPart.match(/!\[(.*?)\]/);
        const urlMatch = subPart.match(/\((.*?)\)/);
        const alt = altMatch ? altMatch[1] : '';
        const url = urlMatch ? urlMatch[1] : '';

        return (
          <div key={idx} className="my-2 overflow-hidden rounded-lg border border-zinc-200/30 bg-black/5 dark:bg-white/5 inline-block max-w-full">
            <img
              src={url}
              alt={alt}
              className="max-h-[180px] max-w-full object-cover cursor-zoom-in rounded-lg"
              onClick={() => window.open(url, '_blank')}
            />
          </div>
        );
      }

      return subPart;
    });
  };

  const parseMarkdown = (text: string): React.ReactNode[] => {
    if (!text) {
      return [];
    }

    const parts = text.split(/(```[\s\S]*?```)/g);

    return parts.map((part, index) => {
      if (part.startsWith('```') && part.endsWith('```')) {
        const code = part.slice(3, -3).trim();
        const firstLineBreak = code.indexOf('\n');
        const language = firstLineBreak > 0 ? code.substring(0, firstLineBreak) : '';
        const displayCode = firstLineBreak > 0 ? code.substring(firstLineBreak + 1) : code;

        return (
          <pre key={index} className="my-2 overflow-x-auto rounded-lg bg-zinc-950 p-3 font-mono text-xs text-zinc-200 dark:bg-zinc-900 dark:border dark:border-zinc-800">
            {language && <div className="mb-1 text-[9px] font-bold uppercase tracking-wider text-zinc-500">{language}</div>}
            <code className="block select-text whitespace-pre">{displayCode}</code>
          </pre>
        );
      }

      const lines = part.split('\n');

      return (
        <div key={index} className="space-y-1">
          {lines.map((line, lIdx) => {
            if (line.trim().startsWith('- ') || line.trim().startsWith('* ')) {
              const listContent = line.trim().substring(2);

              return (
                <ul key={lIdx} className="list-disc pl-5 my-1 text-zinc-700 dark:text-zinc-300">
                  <li>{renderInlineStyles(listContent)}</li>
                </ul>
              );
            }

            return (
              <p key={lIdx} className="min-h-[1rem] leading-relaxed text-zinc-800 dark:text-zinc-250">
                {renderInlineStyles(line)}
              </p>
            );
          })}
        </div>
      );
    });
  };

  return (
    <div className="fixed right-6 bottom-6 z-50 flex flex-col items-end font-sans">
      {/* Active Chat Window */}
      {isOpen && (
        <div className="mb-4 flex h-[600px] w-[420px] flex-col overflow-hidden rounded-2xl border border-zinc-200/50 bg-white/90 shadow-2xl backdrop-blur-xl transition-all duration-300 dark:border-zinc-800/50 dark:bg-zinc-900/90">

          {/* Header */}
          <div className="flex items-center justify-between bg-gradient-to-r from-rose-500 via-pink-500 to-amber-500 p-4 text-white">
            <div className="flex items-center gap-2.5">
              <div className="flex h-9 w-9 items-center justify-center rounded-xl bg-white/20 backdrop-blur-sm shadow-inner">
                <svg className="h-5 w-5 animate-pulse text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                  <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z" />
                  <path d="M19 10v1a7 7 0 0 1-14 0v-1" />
                  <line x1="12" x2="12" y1="19" y2="22" />
                </svg>
              </div>
              <div>
                <h3 className="font-semibold tracking-wide text-sm">{t('chatbot.title')}</h3>
                <span className="text-[10px] text-rose-100 flex items-center gap-1">
                  <span className="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping" />
                  Gemini Online
                </span>
              </div>
            </div>

            <div className="flex items-center gap-1.5">
              {/* History Button */}
              <button
                type="button"
                onClick={() => setShowHistory(!showHistory)}
                className={`rounded-lg p-2 transition-all hover:bg-white/25 ${showHistory ? 'bg-white/20' : ''}`}
                title={t('chatbot.history')}
              >
                <svg className="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <path d="M12 8v4l3 3" />
                  <circle cx="12" cy="12" r="10" />
                </svg>
              </button>

              {/* New Chat Button */}
              <button
                type="button"
                onClick={startNewChat}
                className="rounded-lg p-2 transition-all hover:bg-white/25"
                title={t('chatbot.newChat')}
              >
                <svg className="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <path d="M5 12h14" />
                  <path d="M12 5v14" />
                </svg>
              </button>

              {/* Close Button */}
              <button
                type="button"
                onClick={() => setIsOpen(false)}
                className="rounded-lg p-2 transition-all hover:bg-white/25"
              >
                <svg className="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                  <path d="M18 6 6 18" />
                  <path d="m6 6 12 12" />
                </svg>
              </button>
            </div>
          </div>

          {/* History Panel Overlay */}
          {showHistory && (
            <div className="flex-1 overflow-y-auto bg-zinc-50/95 p-4 dark:bg-zinc-950/95 absolute inset-x-0 bottom-[84px] top-[68px] z-20 flex flex-col border-b border-zinc-200/50 dark:border-zinc-800/50">
              <div className="mb-3 text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                {t('chatbot.history')}
              </div>
              {conversations.length === 0 ? (
                <div className="flex flex-1 items-center justify-center text-sm text-zinc-400 dark:text-zinc-500">
                  {t('chatbot.noConversations')}
                </div>
              ) : (
                <div className="space-y-2">
                  {conversations.map((conv) => (
                    <div
                      key={conv.id}
                      onClick={() => loadConversation(conv.id)}
                      className={`group flex items-center justify-between rounded-xl p-3 text-sm cursor-pointer border transition-all ${activeConversationId === conv.id
                          ? 'bg-zinc-200/80 border-zinc-300 dark:bg-zinc-800/80 dark:border-zinc-700'
                          : 'bg-white border-zinc-100 hover:bg-zinc-100 dark:bg-zinc-900 dark:border-zinc-850 dark:hover:bg-zinc-800/55'
                        }`}
                    >
                      <div className="flex-1 truncate pr-2 font-medium text-zinc-700 dark:text-zinc-300">
                        {conv.title}
                      </div>
                      <button
                        type="button"
                        onClick={(e) => handleDeleteConversation(conv.id, e)}
                        className="rounded-lg p-1.5 text-zinc-400 hover:bg-red-50 hover:text-red-500 dark:text-zinc-500 dark:hover:bg-red-950/30 dark:hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity"
                        title={t('common.delete')}
                      >
                        <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                          <path d="M3 6h18" />
                          <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                          <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                      </button>
                    </div>
                  ))}
                </div>
              )}
            </div>
          )}

          {/* Messages list */}
          <div className="flex-1 overflow-y-auto p-4 space-y-4 bg-zinc-50/40 dark:bg-zinc-950/20">
            {messages.length === 0 ? (
              <div className="flex h-full flex-col items-center justify-center p-6 text-center text-zinc-400 dark:text-zinc-500">
                <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-rose-100 to-amber-100 text-rose-500 dark:from-rose-950/30 dark:to-amber-950/30 dark:text-rose-400">
                  <svg className="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                  </svg>
                </div>
                <p className="text-sm font-semibold text-zinc-700 dark:text-zinc-300">{t('chatbot.welcomeGreeting')}</p>
                <p className="mt-1 text-xs text-zinc-400 dark:text-zinc-500">
                  {t('chatbot.welcomeInstructions')}
                </p>
              </div>
            ) : (
              messages.map((msg) => (
                <div
                  key={msg.id}
                  className={`flex flex-col ${msg.role === 'user' ? 'items-end' : 'items-start'}`}
                >
                  <div
                    className={`max-w-[85%] rounded-2xl px-4 py-3 text-sm shadow-sm transition-all ${msg.role === 'user'
                        ? 'bg-gradient-to-tr from-rose-500 to-amber-500 text-white rounded-tr-none'
                        : 'bg-white border border-zinc-100 text-zinc-800 dark:bg-zinc-850 dark:border-zinc-800 dark:text-zinc-200 rounded-tl-none'
                      }`}
                  >
                    {/* Rendered Markdown Content */}
                    <div className="select-text whitespace-pre-wrap break-words">
                      {msg.role === 'user' ? msg.content : parseMarkdown(msg.content)}
                    </div>

                    {/* Reference Website URL Badge */}
                    {msg.url_info && (
                      <div className="mt-2 flex items-center gap-1.5 rounded-lg bg-zinc-950/10 dark:bg-black/20 p-2 text-xs border border-white/10">
                        <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                          <circle cx="12" cy="12" r="10" />
                          <line x1="2" x2="22" y1="12" y2="12" />
                          <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                        </svg>
                        <span className="truncate max-w-[250px]">
                          {t('chatbot.urlChecked')} <a href={msg.url_info.url} target="_blank" rel="noopener noreferrer" className="underline hover:text-rose-100">{msg.url_info.url}</a>
                        </span>
                      </div>
                    )}

                    {/* Attached files previews */}
                    {msg.attachments && msg.attachments.length > 0 && (
                      <div className="mt-2 space-y-1">
                        {msg.attachments.map((file, fIdx) => (
                          <div key={fIdx} className="overflow-hidden rounded-lg border border-zinc-200/30 bg-black/5 dark:bg-white/5">
                            {file.is_image ? (
                              <img
                                src={file.path}
                                alt={file.name}
                                className="max-h-[140px] max-w-full object-cover cursor-zoom-in"
                                onClick={() => window.open(file.path, '_blank')}
                              />
                            ) : (
                              <a
                                href={file.path}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="flex items-center gap-2 p-2 text-xs font-semibold hover:underline"
                              >
                                <svg className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                                  <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                  <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                </svg>
                                <span className="truncate max-w-[200px]">{file.name}</span>
                              </a>
                            )}
                          </div>
                        ))}
                      </div>
                    )}
                  </div>
                  <span className="mt-1 text-[10px] text-zinc-400 dark:text-zinc-500 px-1">
                    {new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                  </span>
                </div>
              ))
            )}

            {/* AI streaming bubble (shows while receiving) */}
            {isLoading && streamingContent && (
              <div className="flex flex-col items-start">
                <div className="max-w-[85%] rounded-2xl rounded-tl-none bg-white border border-zinc-100 px-4 py-3 shadow-sm dark:bg-zinc-850 dark:border-zinc-800 dark:text-zinc-200 text-sm">
                  <div className="select-text whitespace-pre-wrap break-words">
                    {parseMarkdown(streamingContent)}
                  </div>
                  {/* blinking cursor */}
                  <span className="inline-block h-4 w-0.5 ml-0.5 bg-rose-400 animate-pulse rounded-full align-middle" />
                </div>
              </div>
            )}

            {/* AI thinking skeleton (shows only while waiting for first chunk) */}
            {isLoading && !streamingContent && (
              <div className="flex flex-col items-start">
                <div className="max-w-[85%] rounded-2xl rounded-tl-none bg-white border border-zinc-100 px-4 py-3.5 shadow-sm dark:bg-zinc-850 dark:border-zinc-800 flex items-center gap-2">
                  <div className="flex gap-1">
                    <span className="h-2 w-2 rounded-full bg-rose-400 dark:bg-rose-500 animate-bounce [animation-delay:-0.3s]" />
                    <span className="h-2 w-2 rounded-full bg-rose-400 dark:bg-rose-500 animate-bounce [animation-delay:-0.15s]" />
                    <span className="h-2 w-2 rounded-full bg-rose-400 dark:bg-rose-500 animate-bounce" />
                  </div>
                  <span className="text-xs text-zinc-400 dark:text-zinc-500 font-semibold">{t('chatbot.loading')}</span>
                </div>
              </div>
            )}

            <div ref={messagesEndRef} />
          </div>

          {/* Upload and url indicators */}
          {(selectedFile || isUrlInputOpen) && (
            <div className="px-4 py-2 border-t border-zinc-200/50 bg-zinc-50 dark:border-zinc-800/50 dark:bg-zinc-950/40 space-y-1.5">
              {selectedFile && (
                <div className="flex items-center justify-between rounded-lg bg-zinc-200/70 p-2 text-xs dark:bg-zinc-800">
                  <span className="flex items-center gap-1.5 truncate font-medium text-zinc-700 dark:text-zinc-300">
                    <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                      <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                    {selectedFile.name}
                  </span>
                  <button
                    type="button"
                    onClick={() => setSelectedFile(null)}
                    className="rounded-full p-1 hover:bg-zinc-300 dark:hover:bg-zinc-700"
                  >
                    <svg className="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                      <path d="M18 6 6 18" />
                      <path d="m6 6 12 12" />
                    </svg>
                  </button>
                </div>
              )}

              {isUrlInputOpen && (
                <div className="flex items-center gap-1">
                  <input
                    type="url"
                    placeholder={t('chatbot.inputUrl')}
                    value={inputUrl}
                    onChange={(e) => setInputUrl(e.target.value)}
                    className="flex-1 rounded-lg border border-zinc-200 bg-white px-2.5 py-1.5 text-xs text-zinc-800 outline-none focus:border-rose-400 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
                  />
                  <button
                    type="button"
                    onClick={() => {
                      setInputUrl('');
                      setIsUrlInputOpen(false);
                    }}
                    className="rounded-lg p-1.5 hover:bg-zinc-200 dark:hover:bg-zinc-800"
                  >
                    <svg className="h-3.5 w-3.5 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                      <path d="M18 6 6 18" />
                      <path d="m6 6 12 12" />
                    </svg>
                  </button>
                </div>
              )}
            </div>
          )}

          {/* Message Input Footer Form */}
          <form onSubmit={handleSendMessage} className="border-t border-zinc-200/50 p-3 bg-white dark:border-zinc-800/50 dark:bg-zinc-900 flex items-center gap-2">
            <div className="flex items-center gap-1">
              {/* File Upload Button */}
              <input
                type="file"
                ref={fileInputRef}
                onChange={handleFileChange}
                className="hidden"
                accept="image/*,application/pdf,text/plain,.doc,.docx,.xls,.xlsx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
              />
              <button
                type="button"
                onClick={triggerFileUpload}
                className="rounded-xl p-2.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 dark:text-zinc-500 dark:hover:bg-zinc-800 dark:hover:text-zinc-300 transition-all"
                title={t('chatbot.uploadFile')}
              >
                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                </svg>
              </button>

              {/* URL Reference Button */}
              <button
                type="button"
                onClick={() => setIsUrlInputOpen(!isUrlInputOpen)}
                className={`rounded-xl p-2.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 dark:text-zinc-500 dark:hover:bg-zinc-800 dark:hover:text-zinc-300 transition-all ${isUrlInputOpen ? 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' : ''}`}
                title={t('chatbot.inputUrl')}
              >
                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <circle cx="12" cy="12" r="10" />
                  <line x1="2" x2="22" y1="12" y2="12" />
                  <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                </svg>
              </button>
            </div>

            {/* Input Message box */}
            <input
              type="text"
              placeholder={t('chatbot.placeholder')}
              value={inputText}
              onChange={(e) => setInputText(e.target.value)}
              disabled={isLoading}
              className="flex-1 rounded-xl border border-zinc-200 bg-zinc-50/50 px-3.5 py-2.5 text-sm text-zinc-800 outline-none transition-all focus:border-rose-400 focus:bg-white dark:border-zinc-800 dark:bg-zinc-950/50 dark:text-zinc-100 dark:focus:border-rose-500 dark:focus:bg-zinc-950"
            />

            {/* Send Button */}
            <button
              type="submit"
              disabled={isLoading || (!inputText.trim() && !selectedFile && !inputUrl.trim())}
              className="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-rose-500 to-amber-500 text-white shadow-md transition-all hover:scale-105 active:scale-95 disabled:scale-100 disabled:opacity-40"
            >
              <svg className="h-5 w-5 rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                <line x1="22" x2="11" y1="2" y2="13" />
                <polygon points="22 2 15 22 11 13 2 9 22 2" />
              </svg>
            </button>
          </form>
        </div>
      )}

      {/* Floating Chat Trigger Bubble Button */}
      <button
        type="button"
        onClick={() => setIsOpen(!isOpen)}
        className="flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-r from-rose-500 via-pink-500 to-amber-500 text-white shadow-xl transition-all duration-300 hover:scale-110 active:scale-90 hover:rotate-12 cursor-pointer relative group"
        aria-label="Toggle Chatbot"
      >
        <span className="absolute -inset-1 rounded-full bg-gradient-to-r from-rose-500 to-amber-500 opacity-20 blur-md group-hover:opacity-40 transition-opacity animate-pulse" />

        {isOpen ? (
          <svg className="h-6 w-6 relative z-10 transition-transform duration-300 rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
            <line x1="18" x2="6" y1="6" y2="18" />
            <line x1="6" x2="18" y1="6" y2="18" />
          </svg>
        ) : (
          <svg className="h-6.5 w-6.5 relative z-10 animate-bounce [animation-duration:3s]" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            <circle cx="9" cy="9" r="1" fill="currentColor" />
            <circle cx="15" cy="9" r="1" fill="currentColor" />
            <path d="M9 13a5 5 0 0 0 6 0" />
          </svg>
        )}
      </button>
    </div>
  );
}
