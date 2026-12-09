<?php

declare(strict_types=1);

namespace App\ValueObject;

/**
 * Psychrometric equation with the Magnus saturation pressure over water, solved by bisection at the station pressure.
 */
final readonly class WetBulb
{
    /** Magnus coefficient, hPa. */
    private const float MAGNUS_E0 = 6.112;

    /** Magnus coefficient, dimensionless. */
    private const float MAGNUS_A = 17.62;

    /** Magnus coefficient, °C. */
    private const float MAGNUS_B = 243.12;

    /** Psychrometer coefficient of a ventilated wet bulb, 1/K. */
    private const float PSYCHROMETER = 0.00066;

    /** Its temperature dependence, 1/K. */
    private const float PSYCHROMETER_SLOPE = 0.00115;

    private const float TOLERANCE_CELSIUS = 0.001;

    private function __construct(public float $celsius) {}

    public static function of(MeasurementData $data): self
    {
        $temperature = $data->temperature / 100;
        $hectopascals = $data->pressure / 100;
        $vapour = $data->humidity / 10000 * self::saturation($temperature);

        $low = $temperature - 40.0;
        $high = $temperature;

        while ($high - $low > self::TOLERANCE_CELSIUS) {
            $wetBulb = ($low + $high) / 2;
            $psychrometric = self::saturation($wetBulb)
                - self::PSYCHROMETER * (1 + self::PSYCHROMETER_SLOPE * $wetBulb) * $hectopascals * ($temperature - $wetBulb);

            if ($psychrometric > $vapour) {
                $high = $wetBulb;
            } else {
                $low = $wetBulb;
            }
        }

        return new self(($low + $high) / 2);
    }

    public function celsius(int $decimals = 1): float
    {
        return round($this->celsius, $decimals);
    }

    private static function saturation(float $celsius): float
    {
        return self::MAGNUS_E0 * exp(self::MAGNUS_A * $celsius / (self::MAGNUS_B + $celsius));
    }
}
