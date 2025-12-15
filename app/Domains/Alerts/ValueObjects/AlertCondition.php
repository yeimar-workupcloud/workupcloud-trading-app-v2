<?php

declare(strict_types=1);

namespace App\Domains\Alerts\ValueObjects;

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertOperator;
use Illuminate\Contracts\Support\Arrayable;
use InvalidArgumentException;

final class AlertCondition implements Arrayable
{
    public function __construct(
        public readonly ?AlertMetric $metric = null,
        public readonly ?AlertOperator $operator = null,
        public readonly float|int|null $value = null,
        public readonly ?string $logic = null, // 'AND' or 'OR'
        /** @var AlertCondition[]|null */
        public readonly ?array $conditions = null,
    ) {
        $this->validate();
    }

    private function validate(): void
    {
        if ($this->logic) {
            // Composite Validation
            if (! in_array(strtoupper($this->logic), ['AND', 'OR'])) {
                throw new InvalidArgumentException("Invalid logic operator: {$this->logic}");
            }
            if (empty($this->conditions)) {
                throw new InvalidArgumentException('Composite condition must have sub-conditions');
            }
        } else {
            // Atomic Validation
            if (! $this->metric || ! $this->operator || $this->value === null) {
                throw new InvalidArgumentException('Atomic condition requires metric, operator, and value');
            }
        }
    }

    public static function fromArray(array $data): self
    {
        if (isset($data['logic'])) {
            return new self(
                logic: $data['logic'],
                conditions: array_map(fn ($c) => self::fromArray($c), $data['conditions'] ?? [])
            );
        }

        return new self(
            metric: AlertMetric::tryFrom($data['metric'] ?? ''),
            operator: AlertOperator::tryFrom($data['operator'] ?? ''),
            value: $data['value'] ?? null
        );
    }

    public function toArray(): array
    {
        if ($this->logic) {
            return [
                'logic' => $this->logic,
                'conditions' => array_map(fn ($c) => $c->toArray(), $this->conditions ?? []),
            ];
        }

        return [
            'metric' => $this->metric?->value,
            'operator' => $this->operator?->value,
            'value' => $this->value,
        ];
    }
}
