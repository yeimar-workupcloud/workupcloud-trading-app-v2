import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
export const signIn = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signIn.url(options),
    method: 'post',
})

signIn.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-in',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
signIn.url = (options?: RouteQueryOptions) => {
    return signIn.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
signIn.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signIn.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
const signInForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signIn.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
signInForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signIn.url(options),
    method: 'post',
})

signIn.form = signInForm

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
export const signUp = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signUp.url(options),
    method: 'post',
})

signUp.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-up',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
signUp.url = (options?: RouteQueryOptions) => {
    return signUp.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
signUp.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signUp.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
const signUpForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signUp.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
signUpForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signUp.url(options),
    method: 'post',
})

signUp.form = signUpForm

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
export const signOut = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signOut.url(options),
    method: 'post',
})

signOut.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-out',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
signOut.url = (options?: RouteQueryOptions) => {
    return signOut.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
signOut.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: signOut.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
const signOutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signOut.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
signOutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: signOut.url(options),
    method: 'post',
})

signOut.form = signOutForm

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
export const me = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: me.url(options),
    method: 'get',
})

me.definition = {
    methods: ["get","head"],
    url: '/api/v1/auth/me',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
me.url = (options?: RouteQueryOptions) => {
    return me.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
me.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: me.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
me.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: me.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
const meForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: me.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
meForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: me.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/MeController.php:18
* @route '/api/v1/auth/me'
*/
meForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: me.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

me.form = meForm

const auth = {
    signIn: Object.assign(signIn, signIn),
    signUp: Object.assign(signUp, signUp),
    signOut: Object.assign(signOut, signOut),
    me: Object.assign(me, me),
}

export default auth