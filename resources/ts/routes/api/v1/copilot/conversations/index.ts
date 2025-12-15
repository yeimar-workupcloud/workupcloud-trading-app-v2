import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/conversations',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:24
* @route '/api/v1/copilot/conversations'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/conversations/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:31
* @route '/api/v1/copilot/conversations/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:45
* @route '/api/v1/copilot/conversations/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/copilot/conversations/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:45
* @route '/api/v1/copilot/conversations/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:45
* @route '/api/v1/copilot/conversations/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:45
* @route '/api/v1/copilot/conversations/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotConversationController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotConversationController.php:45
* @route '/api/v1/copilot/conversations/{id}'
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

const conversations = {
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    destroy: Object.assign(destroy, destroy),
}

export default conversations