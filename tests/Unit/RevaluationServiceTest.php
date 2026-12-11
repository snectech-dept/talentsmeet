<?php

use App\Services\RevaluationService;

it('uses the fixed revaluation fee and refund threshold', function () {
    expect(RevaluationService::FEE)->toBe(150)
        ->and(RevaluationService::REFUND_PERCENTAGE)->toBe(15);
});

it('calculates the academic grade from the revised total', function () {
    $service = new RevaluationService();

    expect($service->grade(36, 50))->toBe(['B+', 8.0])
        ->and($service->grade(30, 50))->toBe(['B', 7.0])
        ->and($service->grade(10, 50))->toBe(['F', 0.0]);
});
