<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\Locale;
use App\Enums\PrecipitationForm;
use App\Enums\RainIntensity;
use App\Enums\WindIntensity;
use App\Models\Measurement;
use App\Models\Sensor;
use App\Models\StationReport;
use App\Queries\LatestStationReport;
use App\Queries\RainHearing;
use App\Queries\StationRecord;
use App\Queries\Stations;
use App\ValueObject\BoardReport;
use App\ValueObject\ChartWindow;
use App\ValueObject\LocalTime;
use App\ValueObject\RainSpell;
use App\ValueObject\Readout;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * @phpstan-import-type Report from BoardReport
 *
 * @property-read Collection<int, Sensor> $sensors
 * @property-read ?Sensor $selectedSensor
 * @property-read bool $hasSensorChoice
 * @property-read ?Measurement $newestMeasurement
 * @property-read bool $isSilent
 * @property-read ?string $measuredAt
 * @property-read ?string $measuredAgo
 * @property-read Report|null $stationReport
 * @property-read int $currentYear
 * @property-read ?RainSpell $rainNow
 * @property-read ?RainIntensity $rainIntensity
 * @property-read ?PrecipitationForm $precipitationForm
 * @property-read ?WindIntensity $windIntensity
 */
abstract class StationPage extends Component
{
    #[Url]
    public ?string $sensor = null;

    /** Start of the trailing 24 hours, fixed per request so the measured and estimated traces share rows. */
    private ?int $dayStart = null;

    public function mount(): void
    {
        $this->normaliseSensor();
    }

    public function updatedSensor(): void
    {
        $this->normaliseSensor();
    }

    /**
     * @return Collection<int, Sensor>
     */
    #[Computed]
    public function sensors(): Collection
    {
        return new Stations()->all();
    }

    #[Computed]
    public function selectedSensor(): ?Sensor
    {
        return $this->sensors->firstWhere('slug', $this->sensor) ?? $this->sensors->first();
    }

    #[Computed]
    public function hasSensorChoice(): bool
    {
        return $this->sensors->count() >= 2;
    }

    /**
     * @return array{sensor?: string}
     */
    public function sensorQuery(): array
    {
        return $this->hasSensorChoice && $this->sensor !== null ? ['sensor' => $this->sensor] : [];
    }

    public function pageUrl(string $page, ?Locale $locale = null): string
    {
        return route(($locale ?? Locale::current())->routeName($page), $this->sensorQuery());
    }

    #[Computed]
    public function newestMeasurement(): ?Measurement
    {
        return $this->record()->newest();
    }

    #[Computed]
    public function isSilent(): bool
    {
        return $this->newestMeasurement === null
            || $this->newestMeasurement->timestamp < now()->getTimestamp() - StationRecord::SILENT_AFTER_SECONDS;
    }

    #[Computed]
    public function measuredAt(): ?string
    {
        return $this->newestMeasurement === null ? null : LocalTime::of($this->newestMeasurement->timestamp)->stamp();
    }

    #[Computed]
    public function measuredAgo(): ?string
    {
        return $this->newestMeasurement === null ? null : LocalTime::of($this->newestMeasurement->timestamp)->ago();
    }

    /**
     * @return Report|null
     */
    #[Computed]
    public function stationReport(): ?array
    {
        $report = new LatestStationReport($this->selectedSensor?->id)->find();

        return $report instanceof StationReport ? BoardReport::of($report)->toArray() : null;
    }

    #[Computed]
    public function currentYear(): int
    {
        return now(LocalTime::TIMEZONE)->year;
    }

    /** Pauses shorter than RainHearing::DRY_SPELL_SECONDS belong to the same rain, as in rain:watch. */
    #[Computed]
    public function rainNow(): ?RainSpell
    {
        if ($this->isSilent) {
            return null;
        }

        return RainSpell::current(
            $this->record()->rainSince($this->dayStart()),
            intdiv(RainHearing::DRY_SPELL_SECONDS, ChartWindow::STEP_SECONDS),
        );
    }

    /** Heavy while the newest window rings the shield, light for the rest of a spell. */
    #[Computed]
    public function rainIntensity(): ?RainIntensity
    {
        if (! $this->rainNow instanceof RainSpell || $this->newestMeasurement === null) {
            return null;
        }

        return Readout::of($this->newestMeasurement->data)->heavyRain() === true ? RainIntensity::Heavy : RainIntensity::Light;
    }

    /** Rain, sleet or snow by the newest reading's wet-bulb temperature, while a spell lasts. */
    #[Computed]
    public function precipitationForm(): ?PrecipitationForm
    {
        if (! $this->rainNow instanceof RainSpell || $this->newestMeasurement === null) {
            return null;
        }

        return Readout::of($this->newestMeasurement->data)->precipitationForm();
    }

    /** The newest window alone: a gust spell has no pause rule yet. */
    #[Computed]
    public function windIntensity(): ?WindIntensity
    {
        if ($this->isSilent || $this->newestMeasurement === null) {
            return null;
        }

        return Readout::of($this->newestMeasurement->data)->wind();
    }

    protected function dayStart(): int
    {
        return $this->dayStart ??= now()->subDay()->getTimestamp();
    }

    protected function record(): StationRecord
    {
        return new StationRecord($this->selectedSensor?->id);
    }

    private function normaliseSensor(): void
    {
        unset($this->selectedSensor);

        $this->sensor = $this->selectedSensor?->slug;
    }
}
