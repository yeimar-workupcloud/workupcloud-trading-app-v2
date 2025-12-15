import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../../../../wayfinder'
/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
const SignUpController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignUpController.url(options),
    method: 'post',
})

SignUpController.definition = {
    methods: ["post"],
    url: '/api/v1/auth/sign-up',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
SignUpController.url = (options?: RouteQueryOptions) => {
    return SignUpController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
SignUpController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: SignUpController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
const SignUpControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignUpController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController::__invoke
* @see app/Domains/Identity/Authentication/Http/Controllers/Api/v1/SignUpController.php:22
* @route '/api/v1/auth/sign-up'
*/
SignUpControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: SignUpController.url(options),
    method: 'post',
})

SignUpController.form = SignUpControllerForm

export default SignUpController