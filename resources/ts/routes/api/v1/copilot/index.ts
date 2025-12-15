import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
import conversations from './conversations'
import messages from './messages'
import commands from './commands'
import agents from './agents'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
export const capabilities = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: capabilities.url(options),
    method: 'get',
})

capabilities.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/capabilities',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
capabilities.url = (options?: RouteQueryOptions) => {
    return capabilities.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
capabilities.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: capabilities.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
capabilities.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: capabilities.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
const capabilitiesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: capabilities.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
capabilitiesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: capabilities.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
capabilitiesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: capabilities.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

capabilities.form = capabilitiesForm

const copilot = {
    conversations: Object.assign(conversations, conversations),
    messages: Object.assign(messages, messages),
    commands: Object.assign(commands, commands),
    capabilities: Object.assign(capabilities, capabilities),
    agents: Object.assign(agents, agents),
}

export default copilot