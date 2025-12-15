import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/agents',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::index
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:34
* @route '/api/v1/copilot/agents'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::store
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:47
* @route '/api/v1/copilot/agents'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/agents',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::store
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:47
* @route '/api/v1/copilot/agents'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::store
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:47
* @route '/api/v1/copilot/agents'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::store
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:47
* @route '/api/v1/copilot/agents'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::store
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:47
* @route '/api/v1/copilot/agents'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/agents/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::show
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:71
* @route '/api/v1/copilot/agents/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
const update9013bd6d8f2d5aea69692d066bc2507a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update9013bd6d8f2d5aea69692d066bc2507a.url(args, options),
    method: 'put',
})

update9013bd6d8f2d5aea69692d066bc2507a.definition = {
    methods: ["put"],
    url: '/api/v1/copilot/agents/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update9013bd6d8f2d5aea69692d066bc2507a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507a.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update9013bd6d8f2d5aea69692d066bc2507a.url(args, options),
    method: 'put',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
const update9013bd6d8f2d5aea69692d066bc2507aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update9013bd6d8f2d5aea69692d066bc2507a.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507aForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update9013bd6d8f2d5aea69692d066bc2507a.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update9013bd6d8f2d5aea69692d066bc2507a.form = update9013bd6d8f2d5aea69692d066bc2507aForm
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
const update9013bd6d8f2d5aea69692d066bc2507a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update9013bd6d8f2d5aea69692d066bc2507a.url(args, options),
    method: 'patch',
})

update9013bd6d8f2d5aea69692d066bc2507a.definition = {
    methods: ["patch"],
    url: '/api/v1/copilot/agents/{id}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update9013bd6d8f2d5aea69692d066bc2507a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507a.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update9013bd6d8f2d5aea69692d066bc2507a.url(args, options),
    method: 'patch',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
const update9013bd6d8f2d5aea69692d066bc2507aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update9013bd6d8f2d5aea69692d066bc2507a.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::update
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:83
* @route '/api/v1/copilot/agents/{id}'
*/
update9013bd6d8f2d5aea69692d066bc2507aForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update9013bd6d8f2d5aea69692d066bc2507a.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update9013bd6d8f2d5aea69692d066bc2507a.form = update9013bd6d8f2d5aea69692d066bc2507aForm

export const update = {
    '/api/v1/copilot/agents/{id}': update9013bd6d8f2d5aea69692d066bc2507a,
    '/api/v1/copilot/agents/{id}': update9013bd6d8f2d5aea69692d066bc2507a,
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:203
* @route '/api/v1/copilot/agents/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/copilot/agents/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:203
* @route '/api/v1/copilot/agents/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:203
* @route '/api/v1/copilot/agents/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:203
* @route '/api/v1/copilot/agents/{id}'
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
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::destroy
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:203
* @route '/api/v1/copilot/agents/{id}'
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

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::toggle
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:104
* @route '/api/v1/copilot/agents/{id}/toggle'
*/
export const toggle = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

toggle.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/agents/{id}/toggle',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::toggle
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:104
* @route '/api/v1/copilot/agents/{id}/toggle'
*/
toggle.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return toggle.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::toggle
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:104
* @route '/api/v1/copilot/agents/{id}/toggle'
*/
toggle.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::toggle
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:104
* @route '/api/v1/copilot/agents/{id}/toggle'
*/
const toggleForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: toggle.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::toggle
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:104
* @route '/api/v1/copilot/agents/{id}/toggle'
*/
toggleForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: toggle.url(args, options),
    method: 'post',
})

toggle.form = toggleForm

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::execute
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:124
* @route '/api/v1/copilot/agents/{id}/execute'
*/
export const execute = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(args, options),
    method: 'post',
})

execute.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/agents/{id}/execute',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::execute
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:124
* @route '/api/v1/copilot/agents/{id}/execute'
*/
execute.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return execute.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::execute
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:124
* @route '/api/v1/copilot/agents/{id}/execute'
*/
execute.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::execute
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:124
* @route '/api/v1/copilot/agents/{id}/execute'
*/
const executeForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: execute.url(args, options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::execute
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:124
* @route '/api/v1/copilot/agents/{id}/execute'
*/
executeForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: execute.url(args, options),
    method: 'post',
})

execute.form = executeForm

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
export const logs = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: logs.url(args, options),
    method: 'get',
})

logs.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/agents/{id}/logs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
logs.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return logs.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
logs.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: logs.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
logs.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: logs.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
const logsForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: logs.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
logsForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: logs.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotAgentController::logs
* @see app/Domains/Copilot/Http/Controllers/CopilotAgentController.php:170
* @route '/api/v1/copilot/agents/{id}/logs'
*/
logsForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: logs.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

logs.form = logsForm

const CopilotAgentController = { index, store, show, update, destroy, toggle, execute, logs }

export default CopilotAgentController