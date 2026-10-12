import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import conversationsFa5bc0 from './conversations'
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
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
export const conversations = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: conversations.url(args, options),
    method: 'get',
})

conversations.definition = {
    methods: ["get","head"],
    url: '/admin/company-chatbot/conversations/{companyId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
conversations.url = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return conversations.definition.url
            .replace('{companyId}', parsedArgs.companyId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
conversations.get = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: conversations.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
conversations.head = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: conversations.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
    const conversationsForm = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: conversations.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
        conversationsForm.get = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: conversations.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CompanyChatbotController::conversations
 * @see app/Http/Controllers/Admin/CompanyChatbotController.php:57
 * @route '/admin/company-chatbot/conversations/{companyId}'
 */
        conversationsForm.head = (args: { companyId: string | number } | [companyId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: conversations.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    conversations.form = conversationsForm
const companyChatbot = {
    index: Object.assign(index, index),
conversations: Object.assign(conversations, conversationsFa5bc0),
}

export default companyChatbot