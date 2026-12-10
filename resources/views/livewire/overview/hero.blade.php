@php($temperature = $this->metrics['t'] ?? null)
@php($celsius = \App\Enums\Channel::Temperature)
@include('livewire.overview.header')

<x-horizon.today />

@unless (app()->isProduction())
    <x-horizon.preview-controls />
@endunless

<div class="hz-copy hz-gutter">
    <span hidden data-rain-state="{{ $this->rainIntensity?->value ?? 'none' }}" data-fall-state="{{ $this->precipitationForm?->value ?? 'rain' }}" data-wind-state="{{ $this->windIntensity?->value ?? 'calm' }}"></span>
    @if ($temperature === null)
        <p class="hz-kicker">{{ __('overview.hero.waiting') }}</p>
    @else
        @php($shadeNow = $this->temperatureTrace->latest())
        @php($shieldCorrection = $shadeNow === null ? null : round($shadeNow - $temperature['now'], 2))
        @php([$kicker, $temperatureLabel] = match (true) {
            $shadeNow === null => ['in_shield', 'sensor_temperature'],
            $this->isDaylight => ['in_shade', 'shade_temperature'],
            default => ['outdoors', 'outdoor_temperature'],
        })
        <p class="hz-kicker">{{ __('overview.hero.'.$kicker) }}</p>
        <h1 class="hz-temp"><span class="sr-only">{{ __('overview.hero.'.$temperatureLabel) }} </span><x-horizon.kerned-figure :value="$celsius->format($shadeNow ?? $temperature['now'])" /><span class="hz-temp-unit">{{ $celsius->unit() }}</span></h1>
        <p class="hz-sensor">
            <span>{{ __('overview.hero.sensor_in_shield') }} <b>{{ $celsius->format($temperature['now']) }} {{ $celsius->unit() }}</b></span>
            @if ($shadeNow === null)
                <span title="{{ __('overview.hero.estimate_needs') }}">{{ __('overview.hero.estimate_unavailable') }}</span>
            @elseif ($shieldCorrection != 0)
                <span>{{ __('overview.hero.shield_correction') }} <b>{{ $celsius->format($shieldCorrection, signed: true) }} {{ $celsius->unit() }}</b></span>
            @endif
            <span>
                @if (abs($temperature['delta']) < 0.05)
                    {{ __('overview.hero.sensor_steady') }}
                @else
                    {!! __($temperature['delta'] > 0 ? 'overview.hero.sensor_rising' : 'overview.hero.sensor_falling', ['value' => '<b>'.e($celsius->format(abs($temperature['delta'])).' '.$celsius->unit()).'</b>']) !!}
                @endif
            </span>
        </p>
    @endif
    <ul class="hz-chips">
        @if ($this->rainNow !== null)
            <x-horizon.chip :icon="$this->precipitationForm === \App\Enums\PrecipitationForm::Rain ? 'rain' : 'snow'" data-rain-now>{{ $this->precipitationForm?->nowLabel() }}, {{ $this->rainNow->span() }}@if ($this->rainIntensity !== null) · {{ __('overview.hero.rain_intensity.'.$this->rainIntensity->value) }}@endif</x-horizon.chip>
        @endif
        @if ($this->windIntensity !== null)
            <x-horizon.chip icon="wind" data-wind-now>{{ __($this->windIntensity === \App\Enums\WindIntensity::Strong ? 'overview.hero.strong_wind_now' : 'overview.hero.windy_now') }}</x-horizon.chip>
        @endif
        @unless (app()->isProduction())
            <x-horizon.chip icon="rain" data-preview-rain wire:ignore hidden></x-horizon.chip>
            <x-horizon.chip icon="wind" data-preview-wind wire:ignore hidden></x-horizon.chip>
        @endunless
    </ul>
</div>

<x-horizon.day-bar />
