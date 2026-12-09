<?php

declare(strict_types=1);

namespace App\Enums;

/** What falls during heard precipitation, judged by the wet-bulb temperature; the value is the hero's `data-fall`. */
enum PrecipitationForm: string
{
    case Rain = 'rain';
    case Sleet = 'sleet';
    case Snow = 'snow';

    /** Below this wet-bulb temperature flakes reach the ground unmelted. */
    private const float SNOW_BELOW_CELSIUS = 0.5;

    /** Above this they melt into rain on the way down. */
    private const float RAIN_ABOVE_CELSIUS = 1.5;

    public static function forWetBulb(float $celsius): self
    {
        return match (true) {
            $celsius < self::SNOW_BELOW_CELSIUS => self::Snow,
            $celsius > self::RAIN_ABOVE_CELSIUS => self::Rain,
            default => self::Sleet,
        };
    }

    public function nowLabel(): string
    {
        return match ($this) {
            self::Rain => 'Raining now',
            self::Sleet => 'Sleet now',
            self::Snow => 'Snowing now',
        };
    }
}
