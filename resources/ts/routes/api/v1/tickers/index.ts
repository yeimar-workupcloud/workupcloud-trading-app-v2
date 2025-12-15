import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import insights from './insights'
/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::index
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:29
* @route '/api/v1/tickers'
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
* @see \App\Domains\Tickers\Http\Controllers\TickerController::store
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:36
* @route '/api/v1/tickers'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/tickers',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::store
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:36
* @route '/api/v1/tickers'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::store
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:36
* @route '/api/v1/tickers'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::store
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:36
* @route '/api/v1/tickers'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::store
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:36
* @route '/api/v1/tickers'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
export const show = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
show.url = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ticker: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { ticker: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: typeof args.ticker === 'object'
        ? args.ticker.id
        : args.ticker,
    }

    return show.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
show.get = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
show.head = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
const showForm = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
showForm.get = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::show
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:43
* @route '/api/v1/tickers/{ticker}'
*/
showForm.head = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
export const update = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/api/v1/tickers/{ticker}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
update.url = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ticker: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { ticker: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: typeof args.ticker === 'object'
        ? args.ticker.id
        : args.ticker,
    }

    return update.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
update.put = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
update.patch = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
const updateForm = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
updateForm.put = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::update
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:48
* @route '/api/v1/tickers/{ticker}'
*/
updateForm.patch = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Domains\Tickers\Http\Controllers\TickerController::destroy
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:55
* @route '/api/v1/tickers/{ticker}'
*/
export const destroy = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/tickers/{ticker}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::destroy
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:55
* @route '/api/v1/tickers/{ticker}'
*/
destroy.url = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ticker: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { ticker: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: typeof args.ticker === 'object'
        ? args.ticker.id
        : args.ticker,
    }

    return destroy.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::destroy
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:55
* @route '/api/v1/tickers/{ticker}'
*/
destroy.delete = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::destroy
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:55
* @route '/api/v1/tickers/{ticker}'
*/
const destroyForm = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::destroy
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:55
* @route '/api/v1/tickers/{ticker}'
*/
destroyForm.delete = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
export const quote = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: quote.url(args, options),
    method: 'get',
})

quote.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/quote',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
quote.url = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ticker: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { ticker: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: typeof args.ticker === 'object'
        ? args.ticker.id
        : args.ticker,
    }

    return quote.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
quote.get = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: quote.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
quote.head = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: quote.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
const quoteForm = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: quote.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
quoteForm.get = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: quote.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::quote
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:62
* @route '/api/v1/tickers/{ticker}/quote'
*/
quoteForm.head = (args: { ticker: string | { id: string } } | [ticker: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: quote.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

quote.form = quoteForm

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
export const history = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})

history.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
history.url = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ticker: args }
    }

    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: args.ticker,
    }

    return history.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
history.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
history.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
const historyForm = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
historyForm.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Tickers\Http\Controllers\TickerController::history
* @see app/Domains/Tickers/Http/Controllers/TickerController.php:72
* @route '/api/v1/tickers/{ticker}/history'
*/
historyForm.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

history.form = historyForm

const tickers = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    quote: Object.assign(quote, quote),
    history: Object.assign(history, history),
    insights: Object.assign(insights, insights),
}

export default tickers