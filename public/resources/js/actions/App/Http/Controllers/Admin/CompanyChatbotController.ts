import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/company-chatbot',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::index
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:45
 * @route '/admin/company-chatbot'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
export const getConversations = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConversations.url(args, options),
    method: 'get',
})

getConversations.definition = {
    methods: ["get","head"],
    url: '/admin/company-chatbot/conversations/{companyId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
getConversations.url = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { companyId: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    companyId: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        companyId: args.companyId,
                }

    return getConversations.definition.url
            .replace('{companyId}', parsedArgs.companyId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
getConversations.get = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getConversations.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
getConversations.head = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getConversations.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
    const getConversationsForm = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getConversations.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
        getConversationsForm.get = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getConversations.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getConversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
        getConversationsForm.head = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getConversations.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    getConversations.form = getConversationsForm
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
 */
export const getMessages = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMessages.url(args, options),
    method: 'get',
})

getMessages.definition = {
    methods: ["get","head"],
    url: '/admin/company-chatbot/conversations/{id}/messages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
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
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
 */
getMessages.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMessages.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
 */
getMessages.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getMessages.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
 */
    const getMessagesForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: getMessages.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
 */
        getMessagesForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: getMessages.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::getMessages
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:70
 * @route '/admin/company-chatbot/conversations/{id}/messages'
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
* @see \App\Http\Controllers\Admin\CompanyChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:108
 * @route '/admin/company-chatbot/conversations/send'
 */
export const sendMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

sendMessage.definition = {
    methods: ["post"],
    url: '/admin/company-chatbot/conversations/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:108
 * @route '/admin/company-chatbot/conversations/send'
 */
sendMessage.url = (options?: RouteQueryOptions) => {
    return sendMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:108
 * @route '/admin/company-chatbot/conversations/send'
 */
sendMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:108
 * @route '/admin/company-chatbot/conversations/send'
 */
    const sendMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::sendMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:108
 * @route '/admin/company-chatbot/conversations/send'
 */
        sendMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendMessage.url(options),
            method: 'post',
        })
    
    sendMessage.form = sendMessageForm
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:233
 * @route '/admin/company-chatbot/conversations/stream'
 */
export const streamMessage = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: streamMessage.url(options),
    method: 'post',
})

streamMessage.definition = {
    methods: ["post"],
    url: '/admin/company-chatbot/conversations/stream',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:233
 * @route '/admin/company-chatbot/conversations/stream'
 */
streamMessage.url = (options?: RouteQueryOptions) => {
    return streamMessage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:233
 * @route '/admin/company-chatbot/conversations/stream'
 */
streamMessage.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: streamMessage.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:233
 * @route '/admin/company-chatbot/conversations/stream'
 */
    const streamMessageForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: streamMessage.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::streamMessage
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:233
 * @route '/admin/company-chatbot/conversations/stream'
 */
        streamMessageForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: streamMessage.url(options),
            method: 'post',
        })
    
    streamMessage.form = streamMessageForm
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:394
 * @route '/admin/company-chatbot/conversations/{id}'
 */
export const deleteConversation = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteConversation.url(args, options),
    method: 'delete',
})

deleteConversation.definition = {
    methods: ["delete"],
    url: '/admin/company-chatbot/conversations/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:394
 * @route '/admin/company-chatbot/conversations/{id}'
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
* @see \App\Http\Controllers\Admin\CompanyChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:394
 * @route '/admin/company-chatbot/conversations/{id}'
 */
deleteConversation.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteConversation.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:394
 * @route '/admin/company-chatbot/conversations/{id}'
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
* @see \App\Http\Controllers\Admin\CompanyChatbotController::deleteConversation
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:394
 * @route '/admin/company-chatbot/conversations/{id}'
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
const CompanyChatbotController = { index, getConversations, getMessages, sendMessage, streamMessage, deleteConversation }

export default CompanyChatbotController