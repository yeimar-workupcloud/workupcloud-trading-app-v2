import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../../../../wayfinder'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
const progressa1b6a14e2e786bcf7497d2f7a9f49719 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, options),
    method: 'get',
})

progressa1b6a14e2e786bcf7497d2f7a9f49719.definition = {
    methods: ["get","head"],
    url: '/api/v1/system/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
progressa1b6a14e2e786bcf7497d2f7a9f49719.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return progressa1b6a14e2e786bcf7497d2f7a9f49719.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
progressa1b6a14e2e786bcf7497d2f7a9f49719.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
progressa1b6a14e2e786bcf7497d2f7a9f49719.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
const progressa1b6a14e2e786bcf7497d2f7a9f49719Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
progressa1b6a14e2e786bcf7497d2f7a9f49719Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/system/{id}'
*/
progressa1b6a14e2e786bcf7497d2f7a9f49719Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressa1b6a14e2e786bcf7497d2f7a9f49719.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

progressa1b6a14e2e786bcf7497d2f7a9f49719.form = progressa1b6a14e2e786bcf7497d2f7a9f49719Form
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
const progressef949f6390a46109d68ac4135f794836 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progressef949f6390a46109d68ac4135f794836.url(args, options),
    method: 'get',
})

progressef949f6390a46109d68ac4135f794836.definition = {
    methods: ["get","head"],
    url: '/api/v1/jobs/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressef949f6390a46109d68ac4135f794836.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return progressef949f6390a46109d68ac4135f794836.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressef949f6390a46109d68ac4135f794836.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: progressef949f6390a46109d68ac4135f794836.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressef949f6390a46109d68ac4135f794836.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: progressef949f6390a46109d68ac4135f794836.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
const progressef949f6390a46109d68ac4135f794836Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressef949f6390a46109d68ac4135f794836.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressef949f6390a46109d68ac4135f794836Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressef949f6390a46109d68ac4135f794836.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::progress
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:0
* @route '/api/v1/jobs/{id}'
*/
progressef949f6390a46109d68ac4135f794836Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: progressef949f6390a46109d68ac4135f794836.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

progressef949f6390a46109d68ac4135f794836.form = progressef949f6390a46109d68ac4135f794836Form

export const progress = {
    '/api/v1/system/{id}': progressa1b6a14e2e786bcf7497d2f7a9f49719,
    '/api/v1/jobs/{id}': progressef949f6390a46109d68ac4135f794836,
}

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

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
const streamBatchd8305f9ba946c8cac5265be2cb470e5a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, options),
    method: 'get',
})

streamBatchd8305f9ba946c8cac5265be2cb470e5a.definition = {
    methods: ["get","head"],
    url: '/api/v1/jobs/{id}/stream',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamBatchd8305f9ba946c8cac5265be2cb470e5a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return streamBatchd8305f9ba946c8cac5265be2cb470e5a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamBatchd8305f9ba946c8cac5265be2cb470e5a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamBatchd8305f9ba946c8cac5265be2cb470e5a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
const streamBatchd8305f9ba946c8cac5265be2cb470e5aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamBatchd8305f9ba946c8cac5265be2cb470e5aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/jobs/{id}/stream'
*/
streamBatchd8305f9ba946c8cac5265be2cb470e5aForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatchd8305f9ba946c8cac5265be2cb470e5a.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

streamBatchd8305f9ba946c8cac5265be2cb470e5a.form = streamBatchd8305f9ba946c8cac5265be2cb470e5aForm
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
const streamBatch3d41ebcf85b09cd1733dc5d198d9dc60 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, options),
    method: 'get',
})

streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches/{id}/stream',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
const streamBatch3d41ebcf85b09cd1733dc5d198d9dc60Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamBatch3d41ebcf85b09cd1733dc5d198d9dc60Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::streamBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:80
* @route '/api/v1/queue/batches/{id}/stream'
*/
streamBatch3d41ebcf85b09cd1733dc5d198d9dc60Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

streamBatch3d41ebcf85b09cd1733dc5d198d9dc60.form = streamBatch3d41ebcf85b09cd1733dc5d198d9dc60Form

export const streamBatch = {
    '/api/v1/jobs/{id}/stream': streamBatchd8305f9ba946c8cac5265be2cb470e5a,
    '/api/v1/queue/batches/{id}/stream': streamBatch3d41ebcf85b09cd1733dc5d198d9dc60,
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
export const batches = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: batches.url(options),
    method: 'get',
})

batches.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
batches.url = (options?: RouteQueryOptions) => {
    return batches.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
batches.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: batches.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
batches.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: batches.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
const batchesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: batches.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
batchesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: batches.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::batches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:40
* @route '/api/v1/queue/batches'
*/
batchesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: batches.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

batches.form = batchesForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
export const showBatch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showBatch.url(args, options),
    method: 'get',
})

showBatch.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/batches/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showBatch.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showBatch.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showBatch.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showBatch.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showBatch.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showBatch.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
const showBatchForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showBatch.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showBatchForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showBatch.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:50
* @route '/api/v1/queue/batches/{id}'
*/
showBatchForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showBatch.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showBatch.form = showBatchForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
export const retryBatch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryBatch.url(args, options),
    method: 'post',
})

retryBatch.definition = {
    methods: ["post"],
    url: '/api/v1/queue/batches/{id}/retry',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retryBatch.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return retryBatch.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retryBatch.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryBatch.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
const retryBatchForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryBatch.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:60
* @route '/api/v1/queue/batches/{id}/retry'
*/
retryBatchForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryBatch.url(args, options),
    method: 'post',
})

retryBatch.form = retryBatchForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancelBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
export const cancelBatch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBatch.url(args, options),
    method: 'post',
})

cancelBatch.definition = {
    methods: ["post"],
    url: '/api/v1/queue/batches/{id}/cancel',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancelBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancelBatch.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cancelBatch.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancelBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancelBatch.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelBatch.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancelBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
const cancelBatchForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelBatch.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::cancelBatch
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:70
* @route '/api/v1/queue/batches/{id}/cancel'
*/
cancelBatchForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cancelBatch.url(args, options),
    method: 'post',
})

cancelBatch.form = cancelBatchForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
export const failedJobs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: failedJobs.url(options),
    method: 'get',
})

failedJobs.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/failed-jobs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
failedJobs.url = (options?: RouteQueryOptions) => {
    return failedJobs.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
failedJobs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: failedJobs.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
failedJobs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: failedJobs.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
const failedJobsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: failedJobs.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
failedJobsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: failedJobs.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::failedJobs
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:126
* @route '/api/v1/queue/failed-jobs'
*/
failedJobsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: failedJobs.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

failedJobs.form = failedJobsForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
export const showFailedJob = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showFailedJob.url(args, options),
    method: 'get',
})

showFailedJob.definition = {
    methods: ["get","head"],
    url: '/api/v1/queue/failed-jobs/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showFailedJob.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showFailedJob.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showFailedJob.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showFailedJob.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showFailedJob.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showFailedJob.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
const showFailedJobForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showFailedJob.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showFailedJobForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showFailedJob.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::showFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:136
* @route '/api/v1/queue/failed-jobs/{id}'
*/
showFailedJobForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showFailedJob.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showFailedJob.form = showFailedJobForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
export const retryFailedJob = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryFailedJob.url(args, options),
    method: 'post',
})

retryFailedJob.definition = {
    methods: ["post"],
    url: '/api/v1/queue/failed-jobs/{uuid}/retry',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retryFailedJob.url = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return retryFailedJob.definition.url
            .replace('{uuid}', parsedArgs.uuid.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retryFailedJob.post = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryFailedJob.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
const retryFailedJobForm = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryFailedJob.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::retryFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:146
* @route '/api/v1/queue/failed-jobs/{uuid}/retry'
*/
retryFailedJobForm.post = (args: { uuid: string | number } | [uuid: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryFailedJob.url(args, options),
    method: 'post',
})

retryFailedJob.form = retryFailedJobForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroyFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
export const destroyFailedJob = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyFailedJob.url(args, options),
    method: 'delete',
})

destroyFailedJob.definition = {
    methods: ["delete"],
    url: '/api/v1/queue/failed-jobs/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroyFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroyFailedJob.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroyFailedJob.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroyFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroyFailedJob.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyFailedJob.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroyFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
const destroyFailedJobForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroyFailedJob.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::destroyFailedJob
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:156
* @route '/api/v1/queue/failed-jobs/{id}'
*/
destroyFailedJobForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroyFailedJob.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroyFailedJob.form = destroyFailedJobForm

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
export const pruneBatches = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pruneBatches.url(options),
    method: 'post',
})

pruneBatches.definition = {
    methods: ["post"],
    url: '/api/v1/queue/prune-batches',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatches.url = (options?: RouteQueryOptions) => {
    return pruneBatches.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatches.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pruneBatches.url(options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
const pruneBatchesForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: pruneBatches.url(options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatchesForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: pruneBatches.url(options),
    method: 'post',
})

pruneBatches.form = pruneBatchesForm

const QueueController = { progress, index, show, streamBatch, batches, showBatch, retryBatch, cancelBatch, failedJobs, showFailedJob, retryFailedJob, destroyFailedJob, pruneBatches }

export default QueueController