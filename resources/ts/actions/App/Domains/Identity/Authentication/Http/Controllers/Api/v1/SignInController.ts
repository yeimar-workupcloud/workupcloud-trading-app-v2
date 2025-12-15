import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../../../../wayfinder'
/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
const SignInController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignInController.url(options),
    method: 'post',
})

SignInController.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-in',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
SignInController.url = (options?: RouteQueryOptions) => {
    return SignInController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
SignInController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignInController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
const SignInControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignInController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignInController.php:20
* @route '/api/v1/auth/sign-in'
*/
SignInControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignInController.url(options),
    method: 'post',
})

SignInController.form = SignInControllerForm

export default SignInController