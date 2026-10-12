import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
export const index = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/companies/{company}/files',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
index.url = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { company: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    company: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        company: args.company,
                }

    return index.definition.url
            .replace('{company}', parsedArgs.company.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
index.get = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
index.head = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
    const indexForm = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
        indexForm.get = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\CompanyFileController::index
 * @see app/Http/Controllers/Admin/CompanyFileController.php:30
 * @route '/admin/companies/{company}/files'
 */
        indexForm.head = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Admin\CompanyFileController::store
 * @see app/Http/Controllers/Admin/CompanyFileController.php:57
 * @route '/admin/companies/{company}/files'
 */
export const store = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/companies/{company}/files',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::store
 * @see app/Http/Controllers/Admin/CompanyFileController.php:57
 * @route '/admin/companies/{company}/files'
 */
store.url = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { company: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    company: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        company: args.company,
                }

    return store.definition.url
            .replace('{company}', parsedArgs.company.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::store
 * @see app/Http/Controllers/Admin/CompanyFileController.php:57
 * @route '/admin/companies/{company}/files'
 */
store.post = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyFileController::store
 * @see app/Http/Controllers/Admin/CompanyFileController.php:57
 * @route '/admin/companies/{company}/files'
 */
    const storeForm = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyFileController::store
 * @see app/Http/Controllers/Admin/CompanyFileController.php:57
 * @route '/admin/companies/{company}/files'
 */
        storeForm.post = (args: { company: string | number } | [company: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Admin\CompanyFileController::destroy
 * @see app/Http/Controllers/Admin/CompanyFileController.php:99
 * @route '/admin/companies/{company}/files/{file}'
 */
export const destroy = (args: { company: string | number, file: string | number } | [company: string | number, file: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/companies/{company}/files/{file}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::destroy
 * @see app/Http/Controllers/Admin/CompanyFileController.php:99
 * @route '/admin/companies/{company}/files/{file}'
 */
destroy.url = (args: { company: string | number, file: string | number } | [company: string | number, file: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    company: args[0],
                    file: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        company: args.company,
                                file: args.file,
                }

    return destroy.definition.url
            .replace('{company}', parsedArgs.company.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\CompanyFileController::destroy
 * @see app/Http/Controllers/Admin/CompanyFileController.php:99
 * @route '/admin/companies/{company}/files/{file}'
 */
destroy.delete = (args: { company: string | number, file: string | number } | [company: string | number, file: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\CompanyFileController::destroy
 * @see app/Http/Controllers/Admin/CompanyFileController.php:99
 * @route '/admin/companies/{company}/files/{file}'
 */
    const destroyForm = (args: { company: string | number, file: string | number } | [company: string | number, file: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\CompanyFileController::destroy
 * @see app/Http/Controllers/Admin/CompanyFileController.php:99
 * @route '/admin/companies/{company}/files/{file}'
 */
        destroyForm.delete = (args: { company: string | number, file: string | number } | [company: string | number, file: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const files = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default files