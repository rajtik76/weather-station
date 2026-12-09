@php($celsius = \App\Enums\Channel::Temperature)
@php($shadeNow = $this->temperatureTrace->latest())
@php($shadeRange = $this->temperatureTrace->estimateRange())
@php($icons = ['t' => 'shield', 'h' => 'humidity', 'p' => 'pressure', 'n' => 'noise', 'l' => 'light'])
@php($rainNote = match ($this->rainHeard) {
    true => __('overview.channels.rain_heard'),
    false => __('overview.channels.no_rain_heard'),
    null => '',
})

@if ($this->channels !== [] || $this->dewPoint !== null)
    <x-horizon.section aria-labelledby="readings-h">
        <x-horizon.heading id="readings-h">{{ __('overview.channels.heading') }}</x-horizon.heading>
        <p class="hz-lede">{{ __('overview.channels.lede') }}</p>
        <dl class="hz-readings">
            @if ($shadeNow !== null && $shadeRange !== null)
                <x-horizon.reading icon="shade" :label="__('overview.channels.shade')" :value="$celsius->format($shadeNow)" :unit="$celsius->unit()" :trace="$this->temperatureTrace->line($shadeRange['min'], $shadeRange['max'])">
                    min {{ $celsius->format($shadeRange['min']) }} · max {{ $celsius->format($shadeRange['max']) }}
                </x-horizon.reading>
            @endif
            @foreach ($this->channels as $channel)
                @php($figures = $this->metrics[$channel->value])
                @php($trace = \App\ValueObject\Trace::spanning($channel->isLogarithmic() ? array_map(fn (float $value): float => log10(max($value, 0.01)), $figures['trace']) : $figures['trace']))
                @php($silent = in_array($channel, $this->silentChannels, true))
                <x-horizon.reading :icon="$icons[$channel->value]" :label="$channel === $celsius ? __('overview.hero.sensor_in_shield') : $channel->label()" :value="$channel->format($figures['now'])" :unit="$channel->unit()" :trace="$trace->line()" :silent="$silent">
                    min {{ $channel->format($figures['dayMin']) }} · max {{ $channel->format($figures['dayMax']) }}
                    @if ($silent)
                        <br>{{ __('overview.channels.silent') }}
                    @elseif ($channel === \App\Enums\Channel::Noise && $rainNote !== '')
                        <br>{{ $rainNote }}
                    @endif
                </x-horizon.reading>
                @if ($channel === \App\Enums\Channel::Humidity && $this->dewPoint !== null)
                    <x-horizon.reading icon="dew-point" :label="__('overview.channels.dew_point')" :value="$celsius->format($this->dewPoint)" :unit="$celsius->unit()" />
                @endif
                @if ($channel === \App\Enums\Channel::Pressure && isset($this->metrics[\App\Enums\Channel::Noise->value]) && ! $this->isSilent)
                    <x-horizon.reading icon="wind" :label="__('overview.channels.wind')" :value="__('overview.channels.wind_levels.'.($this->windIntensity?->value ?? 'calm'))" />
                @endif
            @endforeach
        </dl>
    </x-horizon.section>
@endif
