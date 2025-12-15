import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../../../../wayfinder'
/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
const SignOutController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignOutController.url(options),
    method: 'post',
})

SignOutController.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-out',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
SignOutController.url = (options?: RouteQueryOptions) => {
    return SignOutController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
SignOutController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignOutController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
const SignOutControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignOutController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignOutController.php:19
* @route '/api/v1/auth/sign-out'
*/
SignOutControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignOutController.url(options),
    method: 'post',
})

SignOutController.form = SignOutControllerForm

export default SignOutController