import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
export const execute = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(options),
    method: 'post',
})

execute.definition = {
    methods: ["post"],
    url: '/api/v1/copilot/commands',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
execute.url = (options?: RouteQueryOptions) => {
    return execute.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
execute.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
const executeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: execute.url(options),
    method: 'post',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCommandController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCommandController.php:20
* @route '/api/v1/copilot/commands'
*/
executeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: execute.url(options),
    method: 'post',
})

execute.form = executeForm

const commands = {
    execute: Object.assign(execute, execute),
}

export default commands