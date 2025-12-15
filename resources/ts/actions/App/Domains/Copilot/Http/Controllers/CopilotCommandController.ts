import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
const CopilotCommandController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: CopilotCommandController.url(options),
    method: 'post',
})

CopilotCommandController.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/commands',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
CopilotCommandController.url = (options?: RouteQueryOptions) => {
    return CopilotCommandController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
CopilotCommandController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: CopilotCommandController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
const CopilotCommandControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: CopilotCommandController.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
CopilotCommandControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: CopilotCommandController.url(options),
    method: 'post',
})

CopilotCommandController.form = CopilotCommandControllerForm

export default CopilotCommandController