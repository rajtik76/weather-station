<?php

declare(strict_types=1);

namespace App\Enums;

/** What the owner saw falling at the station. */
enum Precipitation: string
{
    case Rain = 'rain';
    case Snow = 'snow';
    case None = 'none';

    public function label(): string
    {
        return match ($this) {
            self::Rain => 'raining',
            self::Snow => 'snowing',
            self::None => 'not raining',
        };
    }
}
