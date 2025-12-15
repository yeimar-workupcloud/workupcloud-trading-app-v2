import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/insights',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:29
* @route '/api/v1/insights'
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
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/insights',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
export const show = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/insights/{insight}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
show.url = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { insight: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { insight: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            insight: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        insight: typeof args.insight === 'object'
        ? args.insight.id
        : args.insight,
    }

    return show.definition.url
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
show.get = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
show.head = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
const showForm = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showForm.get = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showForm.head = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Insights\Http\Controllers\InsightController::update
* @see app/Domains/Insights/Http/Controllers/InsightController.php:50
* @route '/api/v1/insights/{insight}'
*/
export const update = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/api/v1/insights/{insight}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::update
* @see app/Domains/Insights/Http/Controllers/InsightController.php:50
* @route '/api/v1/insights/{insight}'
*/
update.url = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { insight: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { insight: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            insight: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        insight: typeof args.insight === 'object'
        ? args.insight.id
        : args.insight,
    }

    return update.definition.url
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::update
* @see app/Domains/Insights/Http/Controllers/InsightController.php:50
* @route '/api/v1/insights/{insight}'
*/
update.put = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::update
* @see app/Domains/Insights/Http/Controllers/InsightController.php:50
* @route '/api/v1/insights/{insight}'
*/
const updateForm = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::update
* @see app/Domains/Insights/Http/Controllers/InsightController.php:50
* @route '/api/v1/insights/{insight}'
*/
updateForm.put = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::destroy
* @see app/Domains/Insights/Http/Controllers/InsightController.php:57
* @route '/api/v1/insights/{insight}'
*/
export const destroy = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/insights/{insight}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::destroy
* @see app/Domains/Insights/Http/Controllers/InsightController.php:57
* @route '/api/v1/insights/{insight}'
*/
destroy.url = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { insight: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { insight: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            insight: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        insight: typeof args.insight === 'object'
        ? args.insight.id
        : args.insight,
    }

    return destroy.definition.url
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::destroy
* @see app/Domains/Insights/Http/Controllers/InsightController.php:57
* @route '/api/v1/insights/{insight}'
*/
destroy.delete = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::destroy
* @see app/Domains/Insights/Http/Controllers/InsightController.php:57
* @route '/api/v1/insights/{insight}'
*/
const destroyForm = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::destroy
* @see app/Domains/Insights/Http/Controllers/InsightController.php:57
* @route '/api/v1/insights/{insight}'
*/
destroyForm.delete = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::summary
* @see app/Domains/Insights/Http/Controllers/InsightController.php:64
* @route '/api/v1/insights/{symbol}/summary'
*/
export const summary = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: summary.url(args, options),
    method: 'post',
})

summary.definition = {
    methods: ["post"],
    url: '/api/v1/insights/{symbol}/summary',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::summary
* @see app/Domains/Insights/Http/Controllers/InsightController.php:64
* @route '/api/v1/insights/{symbol}/summary'
*/
summary.url = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { symbol: args }
    }

    if (Array.isArray(args)) {
        args = {
            symbol: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        symbol: args.symbol,
    }

    return summary.definition.url
            .replace('{symbol}', parsedArgs.symbol.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::summary
* @see app/Domains/Insights/Http/Controllers/InsightController.php:64
* @route '/api/v1/insights/{symbol}/summary'
*/
summary.post = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: summary.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::summary
* @see app/Domains/Insights/Http/Controllers/InsightController.php:64
* @route '/api/v1/insights/{symbol}/summary'
*/
const summaryForm = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: summary.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::summary
* @see app/Domains/Insights/Http/Controllers/InsightController.php:64
* @route '/api/v1/insights/{symbol}/summary'
*/
summaryForm.post = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: summary.url(args, options),
    method: 'post',
})

summary.form = summaryForm

const insights = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    summary: Object.assign(summary, summary),
}

export default insights