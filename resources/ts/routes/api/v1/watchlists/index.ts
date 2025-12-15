import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import tickers from './tickers'
/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/watchlists',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:27
* @route '/api/v1/watchlists'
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
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:34
* @route '/api/v1/watchlists'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/watchlists',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:34
* @route '/api/v1/watchlists'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:34
* @route '/api/v1/watchlists'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:34
* @route '/api/v1/watchlists'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:34
* @route '/api/v1/watchlists'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
export const show = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/watchlists/{watchlist}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
show.url = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { watchlist: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { watchlist: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            watchlist: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist: typeof args.watchlist === 'object'
        ? args.watchlist.id
        : args.watchlist,
    }

    return show.definition.url
            .replace('{watchlist}', parsedArgs.watchlist.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
show.get = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
show.head = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
const showForm = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
showForm.get = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:44
* @route '/api/v1/watchlists/{watchlist}'
*/
showForm.head = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
export const update = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/api/v1/watchlists/{watchlist}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
update.url = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { watchlist: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { watchlist: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            watchlist: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist: typeof args.watchlist === 'object'
        ? args.watchlist.id
        : args.watchlist,
    }

    return update.definition.url
            .replace('{watchlist}', parsedArgs.watchlist.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
update.put = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
update.patch = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
const updateForm = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
updateForm.put = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::update
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:49
* @route '/api/v1/watchlists/{watchlist}'
*/
updateForm.patch = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:56
* @route '/api/v1/watchlists/{watchlist}'
*/
export const destroy = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/watchlists/{watchlist}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:56
* @route '/api/v1/watchlists/{watchlist}'
*/
destroy.url = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { watchlist: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { watchlist: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            watchlist: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist: typeof args.watchlist === 'object'
        ? args.watchlist.id
        : args.watchlist,
    }

    return destroy.definition.url
            .replace('{watchlist}', parsedArgs.watchlist.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:56
* @route '/api/v1/watchlists/{watchlist}'
*/
destroy.delete = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:56
* @route '/api/v1/watchlists/{watchlist}'
*/
const destroyForm = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistController.php:56
* @route '/api/v1/watchlists/{watchlist}'
*/
destroyForm.delete = (args: { watchlist: string | { id: string } } | [watchlist: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const watchlists = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    tickers: Object.assign(tickers, tickers),
}

export default watchlists