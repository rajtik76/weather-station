<?php

declare(strict_types=1);

namespace App\Queries;

use Illuminate\Support\Facades\Cache;

/** Owner's /silent pause of Discord prompts; the last period is kept after it ends. */
final readonly class DiscordSilence
{
    public const string COMMAND = 'silent';

    public const string HOURS_OPTION = 'hours';

    public const int DEFAULT_HOURS = 4;

    public const int MAX_HOURS = 72;

    private const string KEY = 'discord:silence';

    /** @return int end of the silence as a timestamp */
    public function start(int $hours): int
    {
        $from = now()->getTimestamp();
        $until = $from + $hours * 3600;

        Cache::forever(self::KEY, ['from' => $from, 'until' => $until]);

        return $until;
    }

    public function isActive(): bool
    {
        return $this->endedAt() > now()->getTimestamp();
    }

    /** @return int 0 when the owner never silenced */
    public function startedAt(): int
    {
        return $this->period()['from'];
    }

    /** @return int 0 when the owner never silenced */
    public function endedAt(): int
    {
        return $this->period()['until'];
    }

    /**
     * @return array{from: int, until: int}
     */
    private function period(): array
    {
        $period = Cache::get(self::KEY);

        if (! is_array($period) || ! is_int($period['from'] ?? null) || ! is_int($period['until'] ?? null)) {
            return ['from' => 0, 'until' => 0];
        }

        return ['from' => $period['from'], 'until' => $period['until']];
    }
}
