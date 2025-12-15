import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/api/v1/alerts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::index
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:27
* @route '/api/v1/alerts'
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
* @see \App\Domains\Alerts\Http\Controllers\AlertController::store
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:36
* @route '/api/v1/alerts'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/alerts',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::store
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:36
* @route '/api/v1/alerts'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::store
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:36
* @route '/api/v1/alerts'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::store
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:36
* @route '/api/v1/alerts'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::store
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:36
* @route '/api/v1/alerts'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
export const show = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/v1/alerts/{alert}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
show.url = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { alert: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { alert: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            alert: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        alert: typeof args.alert === 'object'
        ? args.alert.id
        : args.alert,
    }

    return show.definition.url
            .replace('{alert}', parsedArgs.alert.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
show.get = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
show.head = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
const showForm = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
showForm.get = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::show
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:43
* @route '/api/v1/alerts/{alert}'
*/
showForm.head = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
export const update = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/api/v1/alerts/{alert}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
update.url = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { alert: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { alert: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            alert: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        alert: typeof args.alert === 'object'
        ? args.alert.id
        : args.alert,
    }

    return update.definition.url
            .replace('{alert}', parsedArgs.alert.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
update.put = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
update.patch = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
const updateForm = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
updateForm.put = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::update
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:52
* @route '/api/v1/alerts/{alert}'
*/
updateForm.patch = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Domains\Alerts\Http\Controllers\AlertController::destroy
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:61
* @route '/api/v1/alerts/{alert}'
*/
export const destroy = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/v1/alerts/{alert}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::destroy
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:61
* @route '/api/v1/alerts/{alert}'
*/
destroy.url = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { alert: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { alert: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            alert: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        alert: typeof args.alert === 'object'
        ? args.alert.id
        : args.alert,
    }

    return destroy.definition.url
            .replace('{alert}', parsedArgs.alert.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::destroy
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:61
* @route '/api/v1/alerts/{alert}'
*/
destroy.delete = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::destroy
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:61
* @route '/api/v1/alerts/{alert}'
*/
const destroyForm = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\Alerts\Http\Controllers\AlertController::destroy
* @see app/Domains/Alerts/Http/Controllers/AlertController.php:61
* @route '/api/v1/alerts/{alert}'
*/
destroyForm.delete = (args: { alert: string | { id: string } } | [alert: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const alerts = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default alerts