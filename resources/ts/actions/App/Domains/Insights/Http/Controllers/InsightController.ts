import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
const showcd14f23c9c3ea8615d2d303485f59bbc = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, options),
    method: 'get',
})

showcd14f23c9c3ea8615d2d303485f59bbc.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/insights/{insight}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showcd14f23c9c3ea8615d2d303485f59bbc.url = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            ticker: args[0],
            insight: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        ticker: args.ticker,
        insight: typeof args.insight === 'object'
        ? args.insight.id
        : args.insight,
    }

    return showcd14f23c9c3ea8615d2d303485f59bbc.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showcd14f23c9c3ea8615d2d303485f59bbc.get = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showcd14f23c9c3ea8615d2d303485f59bbc.head = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
const showcd14f23c9c3ea8615d2d303485f59bbcForm = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showcd14f23c9c3ea8615d2d303485f59bbcForm.get = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showcd14f23c9c3ea8615d2d303485f59bbcForm.head = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showcd14f23c9c3ea8615d2d303485f59bbc.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showcd14f23c9c3ea8615d2d303485f59bbc.form = showcd14f23c9c3ea8615d2d303485f59bbcForm
/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
const showb1fed2e8228c3f8a9b72d806fc9438fa = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, options),
    method: 'get',
})

showb1fed2e8228c3f8a9b72d806fc9438fa.definition = {
    methods: ["get","head"],
    url: '/api/v1/insights/{insight}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showb1fed2e8228c3f8a9b72d806fc9438fa.url = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return showb1fed2e8228c3f8a9b72d806fc9438fa.definition.url
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showb1fed2e8228c3f8a9b72d806fc9438fa.get = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showb1fed2e8228c3f8a9b72d806fc9438fa.head = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
const showb1fed2e8228c3f8a9b72d806fc9438faForm = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showb1fed2e8228c3f8a9b72d806fc9438faForm.get = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/insights/{insight}'
*/
showb1fed2e8228c3f8a9b72d806fc9438faForm.head = (args: { insight: string | { id: string } } | [insight: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showb1fed2e8228c3f8a9b72d806fc9438fa.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showb1fed2e8228c3f8a9b72d806fc9438fa.form = showb1fed2e8228c3f8a9b72d806fc9438faForm

export const show = {
    '/api/v1/tickers/{ticker}/insights/{insight}': showcd14f23c9c3ea8615d2d303485f59bbc,
    '/api/v1/insights/{insight}': showb1fed2e8228c3f8a9b72d806fc9438fa,
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
export const ticker = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ticker.url(args, options),
    method: 'get',
})

ticker.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/insights',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
ticker.url = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return ticker.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
ticker.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
ticker.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ticker.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
const tickerForm = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
tickerForm.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ticker.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::ticker
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
tickerForm.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
const storef5a366c880daede9b7713833d7bbc500 = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storef5a366c880daede9b7713833d7bbc500.url(args, options),
    method: 'post',
})

storef5a366c880daede9b7713833d7bbc500.definition = {
    methods: ["post"],
    url: '/api/v1/tickers/{ticker}/insights',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
storef5a366c880daede9b7713833d7bbc500.url = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return storef5a366c880daede9b7713833d7bbc500.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
storef5a366c880daede9b7713833d7bbc500.post = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storef5a366c880daede9b7713833d7bbc500.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
const storef5a366c880daede9b7713833d7bbc500Form = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storef5a366c880daede9b7713833d7bbc500.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
storef5a366c880daede9b7713833d7bbc500Form.post = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storef5a366c880daede9b7713833d7bbc500.url(args, options),
    method: 'post',
})

storef5a366c880daede9b7713833d7bbc500.form = storef5a366c880daede9b7713833d7bbc500Form
/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
const store56e4ccd7aca8e33bd34e2f302960d933 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store56e4ccd7aca8e33bd34e2f302960d933.url(options),
    method: 'post',
})

store56e4ccd7aca8e33bd34e2f302960d933.definition = {
    methods: ["post"],
    url: '/api/v1/insights',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
store56e4ccd7aca8e33bd34e2f302960d933.url = (options?: RouteQueryOptions) => {
    return store56e4ccd7aca8e33bd34e2f302960d933.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
store56e4ccd7aca8e33bd34e2f302960d933.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store56e4ccd7aca8e33bd34e2f302960d933.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
const store56e4ccd7aca8e33bd34e2f302960d933Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store56e4ccd7aca8e33bd34e2f302960d933.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::store
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/insights'
*/
store56e4ccd7aca8e33bd34e2f302960d933Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store56e4ccd7aca8e33bd34e2f302960d933.url(options),
    method: 'post',
})

store56e4ccd7aca8e33bd34e2f302960d933.form = store56e4ccd7aca8e33bd34e2f302960d933Form

export const store = {
    '/api/v1/tickers/{ticker}/insights': storef5a366c880daede9b7713833d7bbc500,
    '/api/v1/insights': store56e4ccd7aca8e33bd34e2f302960d933,
}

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

const InsightController = { show, ticker, store, index, update, destroy, summary }

export default InsightController