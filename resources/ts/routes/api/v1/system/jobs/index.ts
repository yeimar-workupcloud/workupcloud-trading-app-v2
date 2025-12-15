import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/system/jobs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs'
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
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
export const show = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/system/jobs/{job}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
show.url = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { job: args }
    }

    if (Array.isArray(args)) {
        args = {
            job: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        job: args.job,
    }

    return show.definition.url
            .replace('{job}', parsedArgs.job.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
show.get = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
show.head = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
const showForm = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
showForm.get = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/jobs/{job}'
*/
showForm.head = (args: { job: string | number } | [job: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

const jobs = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
}

export default jobs