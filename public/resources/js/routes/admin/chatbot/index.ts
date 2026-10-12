import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import conversationsFa5bc0 from './conversations'
/**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
export const conversations = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: conversations.url(options),
    method: 'get',
})

conversations.definition = {
    methods: ["get","head"],
    url: '/admin/chatbot/conversations',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
conversations.url = (options?: RouteQueryOptions) => {
    return conversations.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
conversations.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: conversations.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
conversations.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: conversations.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
    const conversationsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: conversations.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
        conversationsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: conversations.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ChatbotController::conversations
 * @see app/Http/Controllers/Admin/ChatbotController.php:31
 * @route '/admin/chatbot/conversations'
 */
        conversationsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: conversations.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    conversations.form = conversationsForm
const chatbot = {
    conversations: Object.assign(conversations, conversationsFa5bc0),
}

export default chatbot