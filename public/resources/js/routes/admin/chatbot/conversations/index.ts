import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
export const messages = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(args, options),
    method: 'get',
})

messages.definition = {
    methods: ["get","head"],
    url: '/admin/chatbot/conversations/{id}/messages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
messages.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return messages.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
messages.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: messages.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
messages.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: messages.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
    const messagesForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: messages.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
        messagesForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: messages.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ChatbotController::messages
 * @see app/Http/Controllers/Admin/ChatbotController.php:44
 * @route '/admin/chatbot/conversations/{id}/messages'
 */
        messagesForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: messages.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    messages.form = messagesForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::send
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
export const send = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
})

send.definition = {
    methods: ["post"],
    url: '/admin/chatbot/conversations/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::send
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
send.url = (options?: RouteQueryOptions) => {
    return send.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::send
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
send.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::send
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
    const sendForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: send.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::send
 * @see app/Http/Controllers/Admin/ChatbotController.php:89
 * @route '/admin/chatbot/conversations/send'
 */
        sendForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: send.url(options),
            method: 'post',
        })
    
    send.form = sendForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::stream
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
export const stream = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stream.url(options),
    method: 'post',
})

stream.definition = {
    methods: ["post"],
    url: '/admin/chatbot/conversations/stream',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::stream
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
stream.url = (options?: RouteQueryOptions) => {
    return stream.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::stream
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
stream.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stream.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::stream
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
    const streamForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stream.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::stream
 * @see app/Http/Controllers/Admin/ChatbotController.php:229
 * @route '/admin/chatbot/conversations/stream'
 */
        streamForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stream.url(options),
            method: 'post',
        })
    
    stream.form = streamForm
/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteMethod
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
export const deleteMethod = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(args, options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/admin/chatbot/conversations/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteMethod
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
deleteMethod.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return deleteMethod.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteMethod
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
deleteMethod.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteMethod
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
    const deleteMethodForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: deleteMethod.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::deleteMethod
 * @see app/Http/Controllers/Admin/ChatbotController.php:410
 * @route '/admin/chatbot/conversations/{id}'
 */
        deleteMethodForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: deleteMethod.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    deleteMethod.form = deleteMethodForm
const conversations = {
    messages: Object.assign(messages, messages),
send: Object.assign(send, send),
stream: Object.assign(stream, stream),
delete: Object.assign(deleteMethod, deleteMethod),
}

export default conversations