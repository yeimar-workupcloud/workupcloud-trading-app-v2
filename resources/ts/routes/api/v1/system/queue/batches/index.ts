import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::index
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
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
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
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
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::show
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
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
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
export const retry = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retry.url(args, options),
    method: 'post',
})

retry.definition = {
    methods: ["post"],
    url: '/api/v1/queue/batches/{id}/retry',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retry.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return retry.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retry.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retry.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
const retryForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retry.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retry
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retryForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retry.url(args, options),
    method: 'post',
})

retry.form = retryForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancel
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
export const cancel = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

cancel.definition = {
    methods: ["post"],
    url: '/api/v1/queue/batches/{id}/cancel',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancel
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancel.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cancel.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancel
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancel.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancel
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
const cancelForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancel.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancel
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancelForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancel.url(args, options),
    method: 'post',
})

cancel.form = cancelForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
export const stream = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stream.url(args, options),
    method: 'get',
})

stream.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches/{id}/stream',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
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
* @route '/api/v1/queue/batches/{id}/stream'
*/
stream.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
stream.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stream.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
const streamForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stream.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::stream
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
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

const batches = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    retry: Object.assign(retry, retry),
    cancel: Object.assign(cancel, cancel),
    stream: Object.assign(stream, stream),
}

export default batches