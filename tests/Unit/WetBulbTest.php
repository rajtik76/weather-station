<?php

declare(strict_types=1);

use App\Enums\PrecipitationForm;
use App\ValueObject\MeasurementDataV1;
use App\ValueObject\WetBulb;

it('reads the wet-bulb temperature off a psychrometric table', function (int $temperature, int $humidity, float $expected): void {
    expect(WetBulb::of(new MeasurementDataV1(temperature: $temperature, humidity: $humidity, pressure: 101325))->celsius)->toEqualWithDelta($expected, 0.2);
})->with([
    'saturated air' => [500, 10000, 5.0],
    'room air' => [2000, 5000, 13.7],
    'raw winter morning' => [10, 9300, -0.4],
]);

it('lets the wet-bulb temperature decide what falls', function (float $wetBulb, PrecipitationForm $form): void {
    expect(PrecipitationForm::forWetBulb($wetBulb))->toBe($form);
})->with([
    'below freezing' => [-0.3, PrecipitationForm::Snow],
    'just under the snow line' => [0.49, PrecipitationForm::Snow],
    'snow line' => [0.5, PrecipitationForm::Sleet],
    'rain line' => [1.5, PrecipitationForm::Sleet],
    'above it' => [1.51, PrecipitationForm::Rain],
]);
