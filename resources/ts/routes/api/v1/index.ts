import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import auth from './auth'
import tickers from './tickers'
import watchlists from './watchlists'
import alerts from './alerts'
import insights from './insights'
import copilot from './copilot'
import system from './system'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
export const progress = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progress.url(args, options),
    method: 'get',
})

progress.definition = {
    methods: ["get","head"],
    url: '/api/v1/jobs/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progress.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return progress.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progress.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progress.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progress.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: progress.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
const progressForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progress.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progress.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progress.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

progress.form = progressForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
export const stream = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stream.url(args, options),
    method: 'get',
})

stream.definition = {
    methods: ["get","head"],
    url: '/api/v1/jobs/{id}/stream',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
stream.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return stream.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
stream.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
stream.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stream.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
const streamForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stream.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

stream.form = streamForm

const v1 = {
    auth: Object.assign(auth, auth),
    tickers: Object.assign(tickers, tickers),
    watchlists: Object.assign(watchlists, watchlists),
    alerts: Object.assign(alerts, alerts),
    insights: Object.assign(insights, insights),
    copilot: Object.assign(copilot, copilot),
    system: Object.assign(system, system),
    progress: Object.assign(progress, progress),
    stream: Object.assign(stream, stream),
}

export default v1