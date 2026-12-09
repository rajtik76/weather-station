<?php

declare(strict_types=1);

namespace App\Enums;

/** Discord slash commands for owner reports. */
enum RainCommand: string
{
    case Rain = 'rain';
    case Snow = 'snow';
    case Dry = 'dry';

    public function precipitation(): Precipitation
    {
        return match ($this) {
            self::Rain => Precipitation::Rain,
            self::Snow => Precipitation::Snow,
            self::Dry => Precipitation::None,
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Rain => 'Report that it is raining at the station',
            self::Snow => 'Report that it is snowing at the station',
            self::Dry => 'Report that nothing is falling at the station',
        };
    }
}
