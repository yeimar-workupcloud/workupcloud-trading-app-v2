import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
import batches from './batches'
import failedJobs from './failed-jobs'
/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
export const pruneBatches = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pruneBatches.url(options),
    method: 'post',
})

pruneBatches.definition = {
    methods: ["post"],
    url: '/api/v1/queue/prune-batches',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatches.url = (options?: RouteQueryOptions) => {
    return pruneBatches.definition.url + queryParams(options)
}

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatches.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pruneBatches.url(options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
const pruneBatchesForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: pruneBatches.url(options),
    method: 'post',
})

/**
* @see \App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController::pruneBatches
* @see app/Domains/System/Queue/Http/Controllers/Api/v1/QueueController.php:168
* @route '/api/v1/queue/prune-batches'
*/
pruneBatchesForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: pruneBatches.url(options),
    method: 'post',
})

pruneBatches.form = pruneBatchesForm

const queue = {
    batches: Object.assign(batches, batches),
    failedJobs: Object.assign(failedJobs, failedJobs),
    pruneBatches: Object.assign(pruneBatches, pruneBatches),
}

export default queue