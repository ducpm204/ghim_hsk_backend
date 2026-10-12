import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
export const getConversations = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConversations.url(options),
    method: 'get',
})

getConversations.definition = {
    methods: ["get","head"],
    url: '/admin/chatbot/conversations',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
getConversations.url = (options?: RouteQueryOptions) => {
    return getConversations.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
getConversations.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConversations.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
getConversations.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getConversations.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
    const getConversationsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getConversations.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
        getConversationsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getConversations.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ChatbotController::getConversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
        getConversationsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getConversations.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getConversations.form = getConversationsForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
export const getMessages = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMessages.url(args, options),
    method: 'get',
})

getMessages.definition = {
    methods: ["get","head"],
    url: '/admin/chatbot/conversations/{id}/messages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
getMessages.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return getMessages.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
getMessages.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMessages.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
getMessages.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getMessages.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
    const getMessagesForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getMessages.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
        getMessagesForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getMessages.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ChatbotController::getMessages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
        getMessagesForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getMessages.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getMessages.form = getMessagesForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

sendMessage.definition = {
    methods: ["post"],
    url: '/admin/chatbot/conversations/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
export const streamMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: streamMessage.url(options),
    method: 'post',
})

streamMessage.definition = {
    methods: ["post"],
    url: '/admin/chatbot/conversations/stream',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
streamMessage.url = (options?: RouteQueryOptions) => {
    return streamMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
streamMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: streamMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
    const streamMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: streamMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
        streamMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: streamMessage.url(options),
            method: 'post',
        })
    
    streamMessage.form = streamMessageForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
export const deleteConversation = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteConversation.url(args, options),
    method: 'delete',
})

deleteConversation.definition = {
    methods: ["delete"],
    url: '/admin/chatbot/conversations/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
deleteConversation.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return deleteConversation.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
deleteConversation.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteConversation.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
    const deleteConversationForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: deleteConversation.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
        deleteConversationForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: deleteConversation.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    deleteConversation.form = deleteConversationForm
const ChatbotController = { getConversations, getMessages, sendMessage, streamMessage, deleteConversation }

export default ChatbotController