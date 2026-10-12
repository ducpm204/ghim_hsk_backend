import { Head, usePage } from '@inertiajs/react';
import React, { useState, useEffect, useRef } from 'react';
import AdminLayout from '@/layouts/AdminLayout';
import { conversations as chatbotConversations } from '@/routes/admin/company-chatbot/index';
import conversationsRoutes from '@/routes/admin/company-chatbot/conversations/index';
import { useTranslation } from '@/utils/i18n';

interface Company {
  id: number;
  name: string;
  code: string;
}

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
  created_at: string;
}

interface Conversation {
  id: string;
  title: string;
  created_at: string;
  updated_at: string;
}

interface IndexProps {
  companies: Company[];
}

export default function Index({ companies }: IndexProps) {
  const { t } = useTranslation();
  const { props } = usePage();
  const [selectedCompanyId, setSelectedCompanyId] = useState<number | null>(null);
  const [conversations, setConversations] = useState<Conversation[]>([]);
  const [activeConversationId, setActiveConversationId] = useState<string | null>(null);
  const [messages, setMessages] = useState<Message[]>([]);
  const [inputText, setInputText] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [streamingContent, setStreamingContent] = useState<string>('');

  const messagesEndRef = useRef<HTMLDivElement>(null);

  // Fetch conversations for the selected company
  const fetchConversations = async (companyId: number) => {
    try {
      const response = await fetch(chatbotConversations.url(companyId), {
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

  // Trigger loading conversations when company changes
  useEffect(() => {
    if (selectedCompanyId !== null) {
      fetchConversations(selectedCompanyId);
      startNewChat();
    } else {
      setConversations([]);
      setMessages([]);
      setActiveConversationId(null);
    }
  }, [selectedCompanyId]);

  // Scroll to bottom
  useEffect(() => {
    if (messagesEndRef.current) {
      messagesEndRef.current.scrollIntoView({ behavior: 'smooth' });
    }
  }, [messages, streamingContent, isLoading]);

  const loadConversation = async (id: string) => {
    setIsLoading(true);
    setActiveConversationId(id);
    setStreamingContent('');

    try {
      const response = await fetch(conversationsRoutes.messages.url(id), {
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
    setInputText('');
    setStreamingContent('');
  };

  const handleDeleteConversation = async (id: string, e: React.MouseEvent) => {
    e.stopPropagation();

    if (!confirm(t('chatbot.deleteConfirm'))) {
      return;
    }

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const response = await fetch(conversationsRoutes.delete.url(id), {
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
        if (selectedCompanyId !== null) {
          fetchConversations(selectedCompanyId);
        }
      }
    } catch (err) {
      console.error('Error deleting conversation:', err);
    }
  };

  const handleSendMessage = async (e: React.FormEvent) => {
    e.preventDefault();

    if (isLoading || !selectedCompanyId || !inputText.trim()) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Build form data
    const formData = new FormData();
    formData.append('message', inputText);
    formData.append('company_id', selectedCompanyId.toString());
    if (activeConversationId) formData.append('conversation_id', activeConversationId);

    // Optimistic user message
    const tempUserMessage: Message = {
      id: Date.now().toString(),
      role: 'user',
      content: inputText,
      created_at: new Date().toISOString(),
    };

    setMessages(prev => [...prev, tempUserMessage]);
    setIsLoading(true);
    setStreamingContent('');
    setInputText('');

    let finalConversationId = activeConversationId;

    try {
      const response = await fetch(conversationsRoutes.stream.url(), {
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

      while (true) {
        const { done, value } = await reader.read();
        if (done) break;

        buffer += decoder.decode(value, { stream: true });

        const lines = buffer.split('\n\n');
        buffer = lines.pop() ?? '';

        for (const line of lines) {
          const trimmed = line.trim();
          if (!trimmed.startsWith('data:')) continue;

          const jsonStr = trimmed.slice(5).trim();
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
            // ignore malformed lines
          }
        }
      }

      // Stream finished — reload messages from server
      if (finalConversationId) {
        const msgResponse = await fetch(conversationsRoutes.messages.url(finalConversationId), {
          headers: { 'Accept': 'application/json' },
        });
        if (msgResponse.ok) {
          const msgData = await msgResponse.json();
          setMessages(msgData.messages || []);
        }
        fetchConversations(selectedCompanyId);
      }

    } catch (err) {
      console.error('Error streaming message:', err);
      alert(t('chatbot.error'));
    } finally {
      setIsLoading(false);
      setStreamingContent('');
    }
  };

  // Inline styles and markdown rendering helper
  const renderInlineStyles = (text: string): React.ReactNode => {
    const parts = text.split(/(\*\*.*?\*\*|`.*?`)/g);

    return parts.map((subPart, idx) => {
      if (subPart.startsWith('**') && subPart.endsWith('**')) {
        return <strong key={idx} className="font-semibold text-zinc-950 dark:text-zinc-50">{subPart.slice(2, -2)}</strong>;
      }
      if (subPart.startsWith('`') && subPart.endsWith('`')) {
        return (
          <code key={idx} className="rounded bg-zinc-200 px-1.5 py-0.5 font-mono text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-200">
            {subPart.slice(1, -1)}
          </code>
        );
      }
      return subPart;
    });
  };

  const parseMarkdown = (text: string): React.ReactNode[] => {
    if (!text) return [];

    // Filter out [References: ...] line from text output to keep it clean,
    // since we already display references in a separate UI block below
    const cleanedText = text.replace(/\[References:\s*.*?\]/gi, '').trim();

    const parts = cleanedText.split(/(```[\s\S]*?```)/g);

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
    <>
      <Head title={t('companyChatbot.title')} />

      <div className="flex h-[calc(100vh-140px)] gap-6 overflow-hidden">
        {/* Left Panel: Company Selector & Chat History */}
        <div className="flex w-80 flex-col rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
          <div className="space-y-4 flex-1 flex flex-col min-h-0">
            {/* Company Selector */}
            <div>
              <label className="block text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 mb-2">
                {t('companyChatbot.selectCompany')}
              </label>
              <select
                value={selectedCompanyId || ''}
                onChange={(e) => setSelectedCompanyId(e.target.value ? Number(e.target.value) : null)}
                className="w-full rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-800 outline-none focus:border-brand dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200"
              >
                <option value="">-- {t('companyChatbot.selectCompany')} --</option>
                {companies.map((company) => (
                  <option key={company.id} value={company.id}>
                    {company.name} ({company.code})
                  </option>
                ))}
              </select>
            </div>

            {/* Chat History Header & New Button */}
            {selectedCompanyId && (
              <div className="flex items-center justify-between border-t border-zinc-150 pt-4 dark:border-zinc-800">
                <span className="text-xs font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                  {t('companyChatbot.history')}
                </span>
                <button
                  onClick={startNewChat}
                  className="rounded-lg p-1.5 hover:bg-zinc-100 dark:hover:bg-zinc-800 text-brand transition-all"
                  title={t('companyChatbot.newChat')}
                >
                  <svg className="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                  </svg>
                </button>
              </div>
            )}

            {/* Conversations list */}
            {selectedCompanyId && (
              <div className="flex-1 overflow-y-auto space-y-2 pr-1">
                {conversations.length === 0 ? (
                  <div className="text-center text-xs text-zinc-400 dark:text-zinc-500 py-10">
                    {t('chatbot.noConversations')}
                  </div>
                ) : (
                  conversations.map((conv) => (
                    <div
                      key={conv.id}
                      onClick={() => loadConversation(conv.id)}
                      className={`group flex items-center justify-between rounded-lg p-2.5 text-xs cursor-pointer border transition-all ${activeConversationId === conv.id
                        ? 'bg-zinc-100 border-zinc-250 dark:bg-zinc-800 dark:border-zinc-700'
                        : 'bg-white border-zinc-100 hover:bg-zinc-50 dark:bg-zinc-900 dark:border-zinc-850 dark:hover:bg-zinc-800/40'
                        }`}
                    >
                      <div className="flex-1 truncate font-medium text-zinc-700 dark:text-zinc-300">
                        {conv.title}
                      </div>
                      <button
                        onClick={(e) => handleDeleteConversation(conv.id, e)}
                        className="rounded p-1 text-zinc-400 hover:bg-red-50 hover:text-red-500 dark:hover:bg-red-950/30 dark:hover:text-red-400 opacity-0 group-hover:opacity-100 transition-opacity"
                      >
                        <svg className="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                          <path d="M3 6h18" />
                          <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                          <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                      </button>
                    </div>
                  ))
                )}
              </div>
            )}
          </div>
        </div>

        {/* Right Panel: Chat Screen */}
        <div className="flex-1 flex flex-col rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 overflow-hidden">
          {!selectedCompanyId ? (
            /* Prompt to select company */
            <div className="flex flex-1 flex-col items-center justify-center p-6 text-center">
              <div className="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 dark:bg-zinc-800 text-zinc-400">
                <svg className="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                  <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                  <line x1="12" y1="22.08" x2="12" y2="12" />
                </svg>
              </div>
              <h3 className="text-base font-bold text-zinc-900 dark:text-white">
                {t('companyChatbot.selectCompanyPrompt')}
              </h3>
              <p className="mt-1 text-sm text-zinc-550 dark:text-zinc-400 max-w-sm">
                {t('companyChatbot.welcomeInstructions')}
              </p>
            </div>
          ) : (
            /* Chat Area */
            <div className="flex-1 flex flex-col min-h-0">
              {/* Chat Messages */}
              <div className="flex-1 overflow-y-auto p-4 space-y-4 bg-zinc-50/20 dark:bg-zinc-950/10">
                {messages.length === 0 ? (
                  <div className="flex h-full flex-col items-center justify-center p-6 text-center text-zinc-400">
                    <div className="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-brand/10 to-teal-500/10 text-brand">
                      <svg className="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                      </svg>
                    </div>
                    <p className="text-sm font-semibold text-zinc-700 dark:text-zinc-300">
                      {t('companyChatbot.welcomeGreeting')}
                    </p>
                    <p className="mt-1 text-xs text-zinc-400 dark:text-zinc-500">
                      {t('companyChatbot.welcomeInstructions')}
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
                          ? 'bg-brand text-white rounded-tr-none'
                          : 'bg-white border border-zinc-150 text-zinc-800 dark:bg-zinc-800 dark:border-zinc-750 dark:text-zinc-200 rounded-tl-none'
                          }`}
                      >
                        <div className="select-text whitespace-pre-wrap break-words">
                          {msg.role === 'user' ? msg.content : parseMarkdown(msg.content)}
                        </div>

                        {/* References / Sourced Files */}
                        {msg.attachments && msg.attachments.length > 0 && (
                          <div className="mt-3 pt-2 border-t border-zinc-100 dark:border-zinc-700/50">
                            <span className="text-[10px] font-bold text-zinc-400 dark:text-zinc-500 block mb-1">
                              {t('companyChatbot.sources')}
                            </span>
                            <div className="flex flex-wrap gap-1.5">
                              {msg.attachments.map((file, fIdx) => (
                                <a
                                  key={fIdx}
                                  href={file.path}
                                  target="_blank"
                                  rel="noopener noreferrer"
                                  className="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50/50 hover:bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-850"
                                >
                                  <svg className="h-3.5 w-3.5 text-zinc-450" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                  </svg>
                                  <span className="truncate max-w-[150px] font-medium">{file.name}</span>
                                </a>
                              ))}
                            </div>
                          </div>
                        )}
                      </div>
                      <span className="mt-1 text-[10px] text-zinc-400 dark:text-zinc-500 px-1">
                        {new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                      </span>
                    </div>
                  ))
                )}

                {/* Streaming Delta */}
                {isLoading && streamingContent && (
                  <div className="flex flex-col items-start">
                    <div className="max-w-[85%] rounded-2xl rounded-tl-none bg-white border border-zinc-150 px-4 py-3 shadow-sm dark:bg-zinc-800 dark:border-zinc-750 dark:text-zinc-200 text-sm">
                      <div className="select-text whitespace-pre-wrap break-words">
                        {parseMarkdown(streamingContent)}
                      </div>
                      <span className="inline-block h-4 w-0.5 ml-0.5 bg-brand animate-pulse rounded-full align-middle" />
                    </div>
                  </div>
                )}

                {/* Loading Skeleton */}
                {isLoading && !streamingContent && (
                  <div className="flex flex-col items-start">
                    <div className="max-w-[85%] rounded-2xl rounded-tl-none bg-white border border-zinc-150 px-4 py-3.5 shadow-sm dark:bg-zinc-800 dark:border-zinc-750 flex items-center gap-2">
                      <div className="flex gap-1">
                        <span className="h-2 w-2 rounded-full bg-brand animate-bounce [animation-delay:-0.3s]" />
                        <span className="h-2 w-2 rounded-full bg-brand animate-bounce [animation-delay:-0.15s]" />
                        <span className="h-2 w-2 rounded-full bg-brand animate-bounce" />
                      </div>
                      <span className="text-xs text-zinc-400 dark:text-zinc-500 font-semibold">{t('chatbot.loading')}</span>
                    </div>
                  </div>
                )}

                <div ref={messagesEndRef} />
              </div>

              {/* Chat Input form */}
              <form onSubmit={handleSendMessage} className="border-t border-zinc-200 p-4 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex items-center gap-3">
                <input
                  type="text"
                  placeholder={t('companyChatbot.placeholder')}
                  value={inputText}
                  onChange={(e) => setInputText(e.target.value)}
                  disabled={isLoading}
                  className="flex-1 rounded-xl border border-zinc-200 bg-zinc-50/50 px-4 py-3 text-sm text-zinc-800 outline-none transition-all focus:border-brand focus:bg-white dark:border-zinc-800 dark:bg-zinc-950/50 dark:text-zinc-100 dark:focus:border-brand dark:focus:bg-zinc-950"
                />

                <button
                  type="submit"
                  disabled={isLoading || !inputText.trim()}
                  className="flex h-11 w-11 items-center justify-center rounded-xl bg-brand text-white shadow-md transition-all hover:scale-105 active:scale-95 disabled:scale-100 disabled:opacity-40"
                >
                  <svg className="h-5 w-5 rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                    <line x1="22" x2="11" y1="2" y2="13" />
                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                  </svg>
                </button>
              </form>
            </div>
          )}
        </div>
      </div>
    </>
  );
}

Index.layout = (page: React.ReactNode) => <AdminLayout>{page}</AdminLayout>;
