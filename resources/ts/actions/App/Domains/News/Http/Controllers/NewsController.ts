import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/news',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::index
* @see app/Domains/News/Http/Controllers/NewsController.php:15
* @route '/api/v1/news'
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
* @see \App\Domains\News\Http\Controllers\NewsController::store
* @see app/Domains/News/Http/Controllers/NewsController.php:20
* @route '/api/v1/news'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/news',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::store
* @see app/Domains/News/Http/Controllers/NewsController.php:20
* @route '/api/v1/news'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\News\Http\Controllers\NewsController::store
* @see app/Domains/News/Http/Controllers/NewsController.php:20
* @route '/api/v1/news'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::store
* @see app/Domains/News/Http/Controllers/NewsController.php:20
* @route '/api/v1/news'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::store
* @see app/Domains/News/Http/Controllers/NewsController.php:20
* @route '/api/v1/news'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
export const general = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: general.url(options),
    method: 'get',
})

general.definition = {
    methods: ["get","head"],
    url: '/api/v1/news/general',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
general.url = (options?: RouteQueryOptions) => {
    return general.definition.url + queryParams(options)
}

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
general.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: general.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
general.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: general.url(options),
    method: 'head',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
const generalForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: general.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
generalForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: general.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::general
* @see app/Domains/News/Http/Controllers/NewsController.php:30
* @route '/api/v1/news/general'
*/
generalForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: general.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

general.form = generalForm

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
export const ticker = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ticker.url(args, options),
    method: 'get',
})

ticker.definition = {
    methods: ["get","head"],
    url: '/api/v1/news/ticker/{symbol}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
ticker.url = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return ticker.definition.url
            .replace('{symbol}', parsedArgs.symbol.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
ticker.get = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
ticker.head = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ticker.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
const tickerForm = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
tickerForm.get = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::ticker
* @see app/Domains/News/Http/Controllers/NewsController.php:35
* @route '/api/v1/news/ticker/{symbol}'
*/
tickerForm.head = (args: { symbol: string | number } | [symbol: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ticker.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

ticker.form = tickerForm

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
export const tickers = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tickers.url(options),
    method: 'get',
})

tickers.definition = {
    methods: ["get","head"],
    url: '/api/v1/news/tickers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
tickers.url = (options?: RouteQueryOptions) => {
    return tickers.definition.url + queryParams(options)
}

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
tickers.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tickers.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
tickers.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: tickers.url(options),
    method: 'head',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
const tickersForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tickers.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
tickersForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tickers.url(options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::tickers
* @see app/Domains/News/Http/Controllers/NewsController.php:40
* @route '/api/v1/news/tickers'
*/
tickersForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: tickers.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

tickers.form = tickersForm

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/news/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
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
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\News\Http\Controllers\NewsController::show
* @see app/Domains/News/Http/Controllers/NewsController.php:25
* @route '/api/v1/news/{id}'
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

const NewsController = { index, store, general, ticker, tickers, show }

export default NewsController