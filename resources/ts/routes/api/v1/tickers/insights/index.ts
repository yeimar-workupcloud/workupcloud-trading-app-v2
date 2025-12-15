import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
export const show = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/insights/{insight}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
show.url = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace('{insight}', parsedArgs.insight.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
show.get = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
show.head = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
const showForm = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showForm.get = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::show
* @see app/Domains/Insights/Http/Controllers/InsightController.php:45
* @route '/api/v1/tickers/{ticker}/insights/{insight}'
*/
showForm.head = (args: { ticker: string | number, insight: string | { id: string } } | [ticker: string | number, insight: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
export const index = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/tickers/{ticker}/insights',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
index.url = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return index.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
index.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
index.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
const indexForm = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
indexForm.get = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::index
* @see app/Domains/Insights/Http/Controllers/InsightController.php:77
* @route '/api/v1/tickers/{ticker}/insights'
*/
indexForm.head = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Insights\Http\Controllers\InsightController::generate
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
export const generate = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generate.url(args, options),
    method: 'post',
})

generate.definition = {
    methods: ["post"],
    url: '/api/v1/tickers/{ticker}/insights',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::generate
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
generate.url = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return generate.definition.url
            .replace('{ticker}', parsedArgs.ticker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::generate
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
generate.post = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generate.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::generate
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
const generateForm = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: generate.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Insights\Http\Controllers\InsightController::generate
* @see app/Domains/Insights/Http/Controllers/InsightController.php:36
* @route '/api/v1/tickers/{ticker}/insights'
*/
generateForm.post = (args: { ticker: string | number } | [ticker: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: generate.url(args, options),
    method: 'post',
})

generate.form = generateForm

const insights = {
    show: Object.assign(show, show),
    index: Object.assign(index, index),
    generate: Object.assign(generate, generate),
}

export default insights