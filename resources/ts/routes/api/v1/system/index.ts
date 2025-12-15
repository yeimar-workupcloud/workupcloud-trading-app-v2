import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import jobs from './jobs'
import queue from './queue'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/system/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
show.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
showForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

const system = {
    show: Object.assign(show, show),
    jobs: Object.assign(jobs, jobs),
    queue: Object.assign(queue, queue),
}

export default system