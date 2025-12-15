<?php

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Alerts\Support\AlertConditionEvaluator;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use App\Domains\Tickers\Models\Ticker;

beforeEach(function () {
    $this->evaluator = new AlertConditionEvaluator;
});

test('evaluates simple price condition true', function () {
    $ticker = new Ticker;
    $ticker->current_price = 160.00; // Mock price

    $alert = new Alert;
    $alert->setRelation('ticker', $ticker);
    // Price > 150
    $alert->condition = new AlertCondition(
        metric: AlertMetric::PRICE,
        operator: AlertOperator::GREATER_THAN,
        value: 150.00
    );

    expect($this->evaluator->check($alert))->toBeTrue();
});

test('evaluates simple price condition false', function () {
    $ticker = new Ticker;
    $ticker->current_price = 140.00;

    $alert = new Alert;
    $alert->setRelation('ticker', $ticker);
    // Price > 150
    $alert->condition = new AlertCondition(
        metric: AlertMetric::PRICE,
        operator: AlertOperator::GREATER_THAN,
        value: 150.00
    );

    expect($this->evaluator->check($alert))->toBeFalse();
});

test('evaluates composite and condition', function () {
    $ticker = new Ticker;
    $ticker->current_price = 160.00;
    $ticker->volume = 2000000;

    $alert = new Alert;
    $alert->setRelation('ticker', $ticker);

    // Price > 150 AND Volume > 1M
    $alert->condition = new AlertCondition(
        logic: 'AND',
        conditions: [
            new AlertCondition(metric: AlertMetric::PRICE, operator: AlertOperator::GREATER_THAN, value: 150.00),
            new AlertCondition(metric: AlertMetric::VOLUME, operator: AlertOperator::GREATER_THAN, value: 1000000),
        ]
    );

    expect($this->evaluator->check($alert))->toBeTrue();

    // Change volume to fail
    $ticker->volume = 500000;
    expect($this->evaluator->check($alert))->toBeFalse();
});

test('evaluates composite or condition', function () {
    $ticker = new Ticker;
    $ticker->current_price = 100.00;
    $ticker->volume = 500000;

    $alert = new Alert;
    $alert->setRelation('ticker', $ticker);

    // Price > 150 OR Volume < 1M
    // Price condition fails (100 is not > 150)
    // Volume condition passes (500k < 1M)
    $alert->condition = new AlertCondition(
        logic: 'OR',
        conditions: [
            new AlertCondition(metric: AlertMetric::PRICE, operator: AlertOperator::GREATER_THAN, value: 150.00),
            new AlertCondition(metric: AlertMetric::VOLUME, operator: AlertOperator::LESS_THAN, value: 1000000),
        ]
    );

    expect($this->evaluator->check($alert))->toBeTrue();
});

test('evaluates nested composite structure', function () {
    // (Price > 100) AND (Volume > 1M OR Change% < -5)
    $ticker = new Ticker;
    $ticker->current_price = 110.00; // Pass
    $ticker->volume = 500000; // Fail
    $ticker->price_change_percentage_24h = -6.0; // Pass (-6 < -5)

    $alert = new Alert;
    $alert->setRelation('ticker', $ticker);

    $alert->condition = new AlertCondition(
        logic: 'AND',
        conditions: [
            new AlertCondition(metric: AlertMetric::PRICE, operator: AlertOperator::GREATER_THAN, value: 100.00),
            new AlertCondition(
                logic: 'OR',
                conditions: [
                    new AlertCondition(metric: AlertMetric::VOLUME, operator: AlertOperator::GREATER_THAN, value: 1000000),
                    new AlertCondition(metric: AlertMetric::CHANGE_PERCENT, operator: AlertOperator::LESS_THAN, value: -5.0),
                ]
            ),
        ]
    );

    expect($this->evaluator->check($alert))->toBeTrue();
});
