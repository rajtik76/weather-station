@php($notes = [
    'h' => __('overview.channels.notes.h'),
    'p' => __('overview.channels.notes.p'),
    'n' => __(match ($this->rainHeard) {
        true => 'overview.channels.notes.n_rain',
        false => 'overview.channels.notes.n_dry',
        null => 'overview.channels.notes.n',
    }),
    'l' => __('overview.channels.notes.l'),
])
@php($channels = array_values(array_filter($this->channels, fn (\App\Enums\Channel $channel): bool => $channel !== \App\Enums\Channel::Temperature)))

@if ($channels !== [] || $this->dewPoint !== null)
    <x-horizon.section aria-labelledby="readings-h">
        <x-horizon.heading id="readings-h">{{ __('overview.channels.heading') }}</x-horizon.heading>
        <p class="hz-lede">{{ __('overview.channels.lede') }}</p>
        <dl class="hz-readings">
            @foreach ($channels as $channel)
                @php($figures = $this->metrics[$channel->value])
                @php($trace = \App\ValueObject\Trace::spanning($channel->isLogarithmic() ? array_map(fn (float $value): float => log10(max($value, 0.01)), $figures['trace']) : $figures['trace']))
                @php($silent = in_array($channel, $this->silentChannels, true))
                <x-horizon.reading :label="$channel->label()" :value="$channel->format($figures['now'])" :unit="$channel->unit()" :trace="$trace->line()" :silent="$silent">
                    min {{ $channel->format($figures['dayMin']) }} · max {{ $channel->format($figures['dayMax']) }} · Δ/h {{ $channel->format($figures['delta'], signed: true) }}<br>
                    @if ($silent)
                        {{ __('overview.channels.silent') }}
                    @endif
                    {{ $notes[$channel->value] }}
                </x-horizon.reading>
            @endforeach
            @if ($this->dewPoint !== null)
                <x-horizon.reading :label="__('overview.channels.dew_point')" :value="\App\Enums\Channel::Temperature->format($this->dewPoint)" :unit="\App\Enums\Channel::Temperature->unit()">
                    {{ __('overview.channels.dew_point_note') }}
                </x-horizon.reading>
            @endif
        </dl>
    </x-horizon.section>
@endif
