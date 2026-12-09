@php($temperature = $this->metrics['t'] ?? null)
@php($celsius = \App\Enums\Channel::Temperature)
<x-horizon.section aria-labelledby="about-h">
    <div class="hz-story">
        <div class="hz-prose">
            <x-horizon.heading id="about-h">{{ __('overview.about.heading') }}</x-horizon.heading>
            <p class="hz-question">{{ __('overview.about.question') }}</p>
            <p>{{ __('overview.about.station') }}</p>
            <p>{{ __('overview.about.correction') }}</p>
            <a class="hz-link" href="{{ $this->pageUrl('charts') }}">{{ __('overview.about.explore') }}</a>
        </div>

        @if ($temperature !== null)
            @php($traceLow = $this->temperatureTrace->low(min($temperature['trace'])))
            @php($traceHigh = max($temperature['trace']))
            @php($trace = \App\ValueObject\Trace::spanning($temperature['trace'], $traceLow, $traceHigh))
            @php($newest = $trace->points[array_key_last($trace->points)])
            @php($shadePath = $this->temperatureTrace->line($traceLow, $traceHigh))
            @php($ticks = \App\ValueObject\Trace::ticks($traceLow, $traceHigh, fn (float $value): float => \App\ValueObject\Trace::levelOf($value, $traceLow, $traceHigh), [0.1, 0.2, 0.5, 1.0, 2.0, 5.0, 10.0]))
            <figure class="hz-card m-0">
                <div class="hz-card-head">
                    <h3>{{ __('overview.about.last_day') }}</h3>
                    <div class="hz-legend">
                        <span><i style="background: var(--ref)"></i>{{ __('overview.about.shade_estimate') }}</span>
                        <span><i style="background: var(--ch1)"></i>{{ __('overview.about.sensor_reading') }}</span>
                        <span>min {{ $celsius->format($temperature['dayMin']) }} · max {{ $celsius->format($temperature['dayMax']) }} {{ $celsius->unit() }}</span>
                    </div>
                </div>
                <div class="hz-plot" role="img" aria-label="{{ __('overview.about.plot_label', ['min' => $celsius->format($temperature['dayMin']), 'max' => $celsius->format($temperature['dayMax']), 'now' => $celsius->format($temperature['now']), 'unit' => $celsius->unit()]) }}">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        @foreach ($ticks as $tick)
                            <line class="hz-plot-grid" x1="0" x2="100" y1="{{ $tick['y'] }}" y2="{{ $tick['y'] }}" />
                        @endforeach
                        <path d="{{ $trace->line() }}" style="stroke: var(--ch1); stroke-width: 2px" />
                        @if ($shadePath !== '')
                            <path data-shade-trace d="{{ $shadePath }}" style="stroke: var(--ref); stroke-width: 2.5px" />
                        @endif
                    </svg>
                    @foreach ($ticks as $tick)
                        <span class="hz-plot-label" style="top: {{ $tick['y'] }}%">{{ \App\ValueObject\Figure::format($tick['value'], 1) }}</span>
                    @endforeach
                    <span class="hz-plot-now" style="left: {{ $newest['x'] }}%; top: {{ $newest['y'] }}%; background: var(--ch1)" aria-hidden="true"></span>
                </div>
                <div class="hz-plot-axis"><span>{{ __('overview.about.day_ago') }}</span><span>{{ __('overview.about.now') }}</span></div>
                <p class="hz-card-note">{{ __('overview.about.plot_note', ['unit' => $celsius->unit()]) }} <a href="{{ $this->pageUrl('comparison') }}" class="link-ink">{{ __('overview.about.compare') }}</a>.</p>
            </figure>
        @endif
    </div>

    @include('livewire.overview.wiring')
</x-horizon.section>
