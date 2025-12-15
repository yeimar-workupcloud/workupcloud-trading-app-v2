<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Support;

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use Illuminate\Support\Facades\Log;
use Throwable;

final class AlertConditionEvaluator
{
    /**
     * Check if alert condition is met
     */
    /**
     * Check if alert condition is met
     */
    public function check(Alert $alert): bool
    {
        if (! $alert->ticker || $alert->ticker->current_price === null) {
            return false;
        }

        try {
            // $alert->condition is now an AlertCondition object due to casting
            /** @var AlertCondition $condition */
            $condition = $alert->condition;

            if (! $condition) {
                return false;
            }

            return $this->evaluateNode($condition, $alert);
        } catch (Throwable $e) {
            Log::error("Error checking alert condition for alert {$alert->id}: ".$e->getMessage());

            return false;
        }
    }

    private function evaluateNode(AlertCondition $node, Alert $alert): bool
    {
        // Composite Logic
        if ($node->logic) {
            $results = array_map(
                fn ($child) => $this->evaluateNode($child, $alert),
                $node->conditions ?? []
            );

            return match (strtoupper($node->logic)) {
                'AND' => ! in_array(false, $results, true), // All must be true
                'OR' => in_array(true, $results, true),    // At least one must be true
                default => false,
            };
        }

        // Atomic Logic
        return $this->evaluateAtomic($node, $alert);
    }

    private function evaluateAtomic(AlertCondition $node, Alert $alert): bool
    {
        $currentValue = $this->getMetricValue($node->metric, $alert);

        if ($currentValue === null) {
            return false;
        }

        $targetValue = $node->value;

        return match ($node->operator) {
            AlertOperator::GREATER_THAN => $currentValue > $targetValue,
            AlertOperator::LESS_THAN => $currentValue < $targetValue,
            AlertOperator::GREATER_THAN_OR_EQUAL => $currentValue >= $targetValue,
            AlertOperator::LESS_THAN_OR_EQUAL => $currentValue <= $targetValue,
            AlertOperator::EQUAL => $currentValue == $targetValue, // Loose equality for floats/ints mix
            AlertOperator::NOT_EQUAL => $currentValue != $targetValue,
            default => false,
        };
    }

    private function getMetricValue(?AlertMetric $metric, Alert $alert): float|int|null
    {
        return match ($metric) {
            AlertMetric::PRICE => (float) $alert->ticker->current_price,
            AlertMetric::VOLUME => (int) $alert->ticker->volume,
            AlertMetric::CHANGE_PERCENT => (float) $alert->ticker->price_change_percentage_24h,
            default => null,
        };
    }
}
