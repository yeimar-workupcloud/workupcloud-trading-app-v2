import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/settings/oauth',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Web\Settings\OAuthController::index
* @see [unknown]:0
* @route '/settings/oauth'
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

const oauth = {
    index: Object.assign(index, index),
}

export default oauth