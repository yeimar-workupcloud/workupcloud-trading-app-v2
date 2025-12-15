import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/failed-jobs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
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
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/failed-jobs/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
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
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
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

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
export const retry = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retry.url(args, options),
    method: 'post',
})

retry.definition = {
    methods: ["post"],
    url: '/api/v1/queue/failed-jobs/{uuid}/retry',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retry.url = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { uuid: args }
    }

    if (Array.isArray(args)) {
        args = {
            uuid: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        uuid: args.uuid,
    }

    return retry.definition.url
            .replace('{uuid}', parsedArgs.uuid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retry.post = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retry.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
const retryForm = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retry.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retryForm.post = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retry.url(args, options),
    method: 'post',
})

retry.form = retryForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroy
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/queue/failed-jobs/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroy
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroy.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroy
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroy
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
const destroyForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroy
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroyForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const failedJobs = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    retry: Object.assign(retry, retry),
    destroy: Object.assign(destroy, destroy),
}

export default failedJobs