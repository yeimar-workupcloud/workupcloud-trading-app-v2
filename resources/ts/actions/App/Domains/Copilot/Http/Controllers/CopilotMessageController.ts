import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
const CopilotMessageController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: CopilotMessageController.url(options),
    method: 'post',
})

CopilotMessageController.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/messages',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
CopilotMessageController.url = (options?: RouteQueryOptions) => {
    return CopilotMessageController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
CopilotMessageController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: CopilotMessageController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
const CopilotMessageControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: CopilotMessageController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotMessageController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotMessageController.php:19
* @route '/api/v1/copilot/messages'
*/
CopilotMessageControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: CopilotMessageController.url(options),
    method: 'post',
})

CopilotMessageController.form = CopilotMessageControllerForm

export default CopilotMessageController