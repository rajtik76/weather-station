<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\Channel;
use App\Queries\TemperatureHistory;
use App\ValueObject\ComparisonDay;
use App\ValueObject\DayFigures;
use App\ValueObject\Readout;
use App\ValueObject\SolarPosition;
use App\ValueObject\StationSite;
use App\ValueObject\TemperatureComparison;
use App\ValueObject\TemperatureTrace;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;

/**
 * The front page; the only one that polls.
 *
 * @phpstan-import-type DayRow from Readout
 * @phpstan-import-type Figures from DayFigures
 * @phpstan-import-type Summary from TemperatureComparison
 *
 * @property-read list<DayRow> $lastDay
 * @property-read array<string, Figures> $metrics
 * @property-read list<Channel> $channels
 * @property-read TemperatureTrace $temperatureTrace
 * @property-read ?bool $rainHeard
 * @property-read bool $isDaylight
 * @property-read Summary $referenceSummary
 * @property-read list<Channel> $silentChannels
 * @property-read array{lat: float, lng: float, radius: int} $approximateLocation
 */
#[Title('site.name')]
class Overview extends StationPage
{
    #[Computed]
    public function temperatureTrace(): TemperatureTrace
    {
        $newest = $this->newestMeasurement?->timestamp;
        $from = $newest === null ? $this->dayStart() : min($this->dayStart(), $newest);
        $readings = resolve(TemperatureHistory::class)->readings($this->selectedSensor?->id, $from, now()->addHour()->getTimestamp());

        return new TemperatureTrace(array_slice($readings, 0, count($this->lastDay)));
    }

    /** Blurs the public map into a circle this wide. */
    private const int LOCATION_RADIUS_METRES = 800;

    /** Stamp of the newest reading already on screen; null before the station's first. */
    #[Locked]
    public ?int $shownReadingAt = null;

    public function mount(): void
    {
        parent::mount();
        $this->shownReadingAt = $this->newestMeasurement?->timestamp;
    }

    public function updatedSensor(): void
    {
        parent::updatedSensor();
        unset($this->newestMeasurement);
        $this->shownReadingAt = $this->newestMeasurement?->timestamp;
    }

    public function render(): View
    {
        $newest = $this->newestMeasurement?->timestamp;
        $readingArrived = $newest !== null && ($this->shownReadingAt === null || $newest > $this->shownReadingAt);
        $this->shownReadingAt = $newest ?? $this->shownReadingAt;

        return view('livewire.overview', ['readingArrived' => $readingArrived]);
    }

    /**
     * The trailing 24 hours, or the newest reading alone if the station is quieter than that.
     *
     * @return list<DayRow>
     */
    #[Computed]
    public function lastDay(): array
    {
        $day = $this->record()->readoutsSince($this->dayStart());

        if ($day === [] && $this->newestMeasurement !== null) {
            return [Readout::of($this->newestMeasurement->data)->toArray()];
        }

        return $day;
    }

    /**
     * @return array<string, Figures>
     */
    #[Computed]
    public function metrics(): array
    {
        return $this->lastDay === [] ? [] : DayFigures::of($this->lastDay)->metrics();
    }

    /**
     * Channels with day figures.
     *
     * @return list<Channel>
     */
    #[Computed]
    public function channels(): array
    {
        return array_values(array_filter(Channel::cases(), fn (Channel $channel): bool => isset($this->metrics[$channel->value])));
    }

    /**
     * Noise and light channels with day figures but missing from the newest window, so their "now" is stale.
     *
     * @return list<Channel>
     */
    #[Computed]
    public function silentChannels(): array
    {
        $newest = $this->lastDay === [] ? null : $this->lastDay[array_key_last($this->lastDay)];

        return array_values(array_filter(
            [Channel::Noise, Channel::Light],
            fn (Channel $channel): bool => isset($this->metrics[$channel->value]) && ($newest[$channel->value] ?? null) === null,
        ));
    }

    /** Shade exists only while the sun is above the horizon. */
    #[Computed]
    public function isDaylight(): bool
    {
        return SolarPosition::at(now()->getTimestamp(), StationSite::LATITUDE, StationSite::LONGITUDE)->elevation > 0;
    }

    /**
     * The reference page's thirty-day deviation, reused for ten minutes: the page polls every minute.
     *
     * @return Summary
     */
    #[Computed]
    public function referenceSummary(): array
    {
        return Cache::remember('overview:reference-summary:'.($this->selectedSensor->id ?? 'none'), now()->addMinutes(10),
            fn (): array => TemperatureComparison::summary(resolve(TemperatureHistory::class)->readings(
                $this->selectedSensor?->id,
                now()->subDays(ComparisonDay::HISTORY_DAYS)->getTimestamp(),
                now()->getTimestamp() + 1,
                withReference: true,
            )));
    }

    #[Computed]
    public function rainHeard(): ?bool
    {
        return $this->isSilent || $this->lastDay === [] ? null : $this->lastDay[array_key_last($this->lastDay)]['r'];
    }

    /**
     * @return array{lat: float, lng: float, radius: int}
     */
    #[Computed]
    public function approximateLocation(): array
    {
        return [
            'lat' => StationSite::LATITUDE,
            'lng' => StationSite::LONGITUDE,
            'radius' => self::LOCATION_RADIUS_METRES,
        ];
    }
}
