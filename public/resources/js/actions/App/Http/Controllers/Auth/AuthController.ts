import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Auth\AuthController::logout
 * @see app/Http/Controllers/Auth/AuthController.php:79
 * @route '/admin/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/admin/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::logout
 * @see app/Http/Controllers/Auth/AuthController.php:79
 * @route '/admin/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::logout
 * @see app/Http/Controllers/Auth/AuthController.php:79
 * @route '/admin/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::logout
 * @see app/Http/Controllers/Auth/AuthController.php:79
 * @route '/admin/logout'
 */
    const logoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: logout.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::logout
 * @see app/Http/Controllers/Auth/AuthController.php:79
 * @route '/admin/logout'
 */
        logoutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: logout.url(options),
            method: 'post',
        })
    
    logout.form = logoutForm
/**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
export const showLoginForm = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showLoginForm.url(options),
    method: 'get',
})

showLoginForm.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
showLoginForm.url = (options?: RouteQueryOptions) => {
    return showLoginForm.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
showLoginForm.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showLoginForm.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
showLoginForm.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showLoginForm.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
    const showLoginFormForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showLoginForm.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
        showLoginFormForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showLoginForm.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Auth\AuthController::showLoginForm
 * @see app/Http/Controllers/Auth/AuthController.php:33
 * @route '/login'
 */
        showLoginFormForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showLoginForm.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showLoginForm.form = showLoginFormForm
/**
* @see \App\Http\Controllers\Auth\AuthController::login
 * @see app/Http/Controllers/Auth/AuthController.php:44
 * @route '/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
})

login.definition = {
    methods: ["post"],
    url: '/login',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::login
 * @see app/Http/Controllers/Auth/AuthController.php:44
 * @route '/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::login
 * @see app/Http/Controllers/Auth/AuthController.php:44
 * @route '/login'
 */
login.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: login.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::login
 * @see app/Http/Controllers/Auth/AuthController.php:44
 * @route '/login'
 */
    const loginForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: login.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::login
 * @see app/Http/Controllers/Auth/AuthController.php:44
 * @route '/login'
 */
        loginForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: login.url(options),
            method: 'post',
        })
    
    login.form = loginForm
/**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
export const showForgotPasswordForm = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showForgotPasswordForm.url(options),
    method: 'get',
})

showForgotPasswordForm.definition = {
    methods: ["get","head"],
    url: '/forgot-password',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
showForgotPasswordForm.url = (options?: RouteQueryOptions) => {
    return showForgotPasswordForm.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
showForgotPasswordForm.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showForgotPasswordForm.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
showForgotPasswordForm.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showForgotPasswordForm.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
    const showForgotPasswordFormForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showForgotPasswordForm.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
        showForgotPasswordFormForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showForgotPasswordForm.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Auth\AuthController::showForgotPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:89
 * @route '/forgot-password'
 */
        showForgotPasswordFormForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showForgotPasswordForm.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showForgotPasswordForm.form = showForgotPasswordFormForm
/**
* @see \App\Http\Controllers\Auth\AuthController::sendResetLinkEmail
 * @see app/Http/Controllers/Auth/AuthController.php:97
 * @route '/forgot-password'
 */
export const sendResetLinkEmail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendResetLinkEmail.url(options),
    method: 'post',
})

sendResetLinkEmail.definition = {
    methods: ["post"],
    url: '/forgot-password',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::sendResetLinkEmail
 * @see app/Http/Controllers/Auth/AuthController.php:97
 * @route '/forgot-password'
 */
sendResetLinkEmail.url = (options?: RouteQueryOptions) => {
    return sendResetLinkEmail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::sendResetLinkEmail
 * @see app/Http/Controllers/Auth/AuthController.php:97
 * @route '/forgot-password'
 */
sendResetLinkEmail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendResetLinkEmail.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::sendResetLinkEmail
 * @see app/Http/Controllers/Auth/AuthController.php:97
 * @route '/forgot-password'
 */
    const sendResetLinkEmailForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: sendResetLinkEmail.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::sendResetLinkEmail
 * @see app/Http/Controllers/Auth/AuthController.php:97
 * @route '/forgot-password'
 */
        sendResetLinkEmailForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: sendResetLinkEmail.url(options),
            method: 'post',
        })
    
    sendResetLinkEmail.form = sendResetLinkEmailForm
/**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
export const showResetPasswordForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showResetPasswordForm.url(args, options),
    method: 'get',
})

showResetPasswordForm.definition = {
    methods: ["get","head"],
    url: '/reset-password/{token}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
showResetPasswordForm.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    token: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        token: args.token,
                }

    return showResetPasswordForm.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
showResetPasswordForm.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showResetPasswordForm.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
showResetPasswordForm.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showResetPasswordForm.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
    const showResetPasswordFormForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showResetPasswordForm.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
        showResetPasswordFormForm.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showResetPasswordForm.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Auth\AuthController::showResetPasswordForm
 * @see app/Http/Controllers/Auth/AuthController.php:138
 * @route '/reset-password/{token}'
 */
        showResetPasswordFormForm.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showResetPasswordForm.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showResetPasswordForm.form = showResetPasswordFormForm
/**
* @see \App\Http\Controllers\Auth\AuthController::resetPassword
 * @see app/Http/Controllers/Auth/AuthController.php:156
 * @route '/reset-password'
 */
export const resetPassword = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPassword.url(options),
    method: 'post',
})

resetPassword.definition = {
    methods: ["post"],
    url: '/reset-password',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\AuthController::resetPassword
 * @see app/Http/Controllers/Auth/AuthController.php:156
 * @route '/reset-password'
 */
resetPassword.url = (options?: RouteQueryOptions) => {
    return resetPassword.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\AuthController::resetPassword
 * @see app/Http/Controllers/Auth/AuthController.php:156
 * @route '/reset-password'
 */
resetPassword.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPassword.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Auth\AuthController::resetPassword
 * @see app/Http/Controllers/Auth/AuthController.php:156
 * @route '/reset-password'
 */
    const resetPasswordForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: resetPassword.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Auth\AuthController::resetPassword
 * @see app/Http/Controllers/Auth/AuthController.php:156
 * @route '/reset-password'
 */
        resetPasswordForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: resetPassword.url(options),
            method: 'post',
        })
    
    resetPassword.form = resetPasswordForm
const AuthController = { logout, showLoginForm, login, showForgotPasswordForm, sendResetLinkEmail, showResetPasswordForm, resetPassword }

export default AuthController