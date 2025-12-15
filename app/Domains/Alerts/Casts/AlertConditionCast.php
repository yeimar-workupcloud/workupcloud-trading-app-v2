<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Casts;

use App\Domains\Alerts\ValueObjects\AlertCondition;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

final class AlertConditionCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?AlertCondition
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        // Handle null/empty from DB if necessary, usually value is null if column is nullable
        if ($value === null) {
            // Return dummy or throw? If column is nullable, we might return null but get declaration says AlertCondition.
            // If the column is nullable, return type should be ?AlertCondition.
            // But existing code expects AlertCondition.
            // Let's assume non-nullable or handle it.
            // For now, if null, we can't create valid AlertCondition without dummy data.
            // But fromArray handles nulls by creating full-null object which fails validation.
            // We return cast as ?AlertCondition logic.
            // But the interface definition is strict.
            // Let's remove return type hint to be safe or use ?AlertCondition.
            return null;
        }

        return AlertCondition::fromArray((array) $value);
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof AlertCondition) {
            return json_encode($value->toArray());
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        throw new InvalidArgumentException('The given value is not an AlertCondition instance or array.');
    }
}
