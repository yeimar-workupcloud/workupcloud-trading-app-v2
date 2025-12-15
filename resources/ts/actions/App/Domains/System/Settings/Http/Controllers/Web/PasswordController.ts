import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../../../wayfinder'
/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/settings/password',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
const editForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
editForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(options),
    method: 'get',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::edit
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:17
* @route '/settings/password'
*/
editForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

edit.form = editForm

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::update
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:25
* @route '/settings/password'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/settings/password',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::update
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:25
* @route '/settings/password'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::update
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:25
* @route '/settings/password'
*/
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::update
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:25
* @route '/settings/password'
*/
const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Domains\System\Settings\Http\Controllers\Web\PasswordController::update
* @see app/Domains/System/Settings/Http/Controllers/Web/PasswordController.php:25
* @route '/settings/password'
*/
updateForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const PasswordController = { edit, update }

export default PasswordController