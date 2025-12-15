import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/messages',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const messages = {
    store: Object.assign(store, store),
}

export default messages