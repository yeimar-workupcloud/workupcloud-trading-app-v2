import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
export const index = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/watchlists/{watchlist_id}/tickers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
index.url = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { watchlist_id: args }
    }

    if (Array.isArray(args)) {
        args = {
            watchlist_id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist_id: args.watchlist_id,
    }

    return index.definition.url
            .replace('{watchlist_id}', parsedArgs.watchlist_id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
index.get = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
index.head = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
const indexForm = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
indexForm.get = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::index
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:29
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
indexForm.head = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:62
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
export const store = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/watchlists/{watchlist_id}/tickers',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:62
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
store.url = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { watchlist_id: args }
    }

    if (Array.isArray(args)) {
        args = {
            watchlist_id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist_id: args.watchlist_id,
    }

    return store.definition.url
            .replace('{watchlist_id}', parsedArgs.watchlist_id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:62
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
store.post = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:62
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
const storeForm = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::store
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:62
* @route '/api/v1/watchlists/{watchlist_id}/tickers'
*/
storeForm.post = (args: { watchlist_id: string | number } | [watchlist_id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
export const show = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
show.url = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            watchlist_id: args[0],
            ticker: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist_id: args.watchlist_id,
        ticker: args.ticker,
    }

    return show.definition.url
            .replace('{watchlist_id}', parsedArgs.watchlist_id.toString())
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
show.get = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
show.head = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
const showForm = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
showForm.get = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::show
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:45
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
showForm.head = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:86
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
export const destroy = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:86
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
destroy.url = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            watchlist_id: args[0],
            ticker: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        watchlist_id: args.watchlist_id,
        ticker: args.ticker,
    }

    return destroy.definition.url
            .replace('{watchlist_id}', parsedArgs.watchlist_id.toString())
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:86
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
destroy.delete = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:86
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
const destroyForm = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Watchlists\Http\Controllers\WatchlistTickerController::destroy
* @see app/Domains/Watchlists/Http/Controllers/WatchlistTickerController.php:86
* @route '/api/v1/watchlists/{watchlist_id}/tickers/{ticker}'
*/
destroyForm.delete = (args: { watchlist_id: string | number, ticker: string | number } | [watchlist_id: string | number, ticker: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const tickers = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    destroy: Object.assign(destroy, destroy),
}

export default tickers