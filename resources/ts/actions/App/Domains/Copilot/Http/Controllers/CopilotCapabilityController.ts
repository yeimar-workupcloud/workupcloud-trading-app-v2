import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
const CopilotCapabilityController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CopilotCapabilityController.url(options),
    method: 'get',
})

CopilotCapabilityController.definition = {
    methods: ["get","head"],
    url: '/api/v1/copilot/capabilities',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
CopilotCapabilityController.url = (options?: RouteQueryOptions) => {
    return CopilotCapabilityController.definition.url + queryParams(options)
}

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
CopilotCapabilityController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CopilotCapabilityController.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
CopilotCapabilityController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: CopilotCapabilityController.url(options),
    method: 'head',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
const CopilotCapabilityControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: CopilotCapabilityController.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
CopilotCapabilityControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: CopilotCapabilityController.url(options),
    method: 'get',
})

/**
* @see \App\Domains\Copilot\Http\Controllers\CopilotCapabilityController::__invoke
* @see app/Domains/Copilot/Http/Controllers/CopilotCapabilityController.php:15
* @route '/api/v1/copilot/capabilities'
*/
CopilotCapabilityControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: CopilotCapabilityController.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

CopilotCapabilityController.form = CopilotCapabilityControllerForm

export default CopilotCapabilityController