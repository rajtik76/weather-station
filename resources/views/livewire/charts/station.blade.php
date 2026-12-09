{{-- Never the SSID or the IP: the page is public. --}}
@php($report = $this->stationReport)
@if ($this->recentTransmissions !== [] || $report !== null)
    <section id="station" class="page-wrap mt-20 grid gap-6 sm:mt-24 lg:grid-cols-[minmax(0,1fr)_380px]" aria-labelledby="station-h">
        <h2 id="station-h" class="m-0 font-display text-[26px] leading-tight font-semibold tracking-[-0.01em] sm:text-[30px] lg:col-span-2">{{ __('charts.station.heading') }}</h2>

        @if ($this->recentTransmissions !== [])
            <div class="min-w-0 rounded-[10px] border border-line bg-screen p-5 sm:p-6" aria-label="{{ __('charts.station.transmissions') }}">
                <p class="label-mono m-0">{{ trans_choice('charts.station.last_windows', count($this->recentTransmissions)) }}</p>
                <ol class="m-0 mt-4 list-none space-y-5 p-0">
                    @foreach ($this->recentTransmissions as $transmission)
                        <li class="min-w-0 border-t border-line pt-4 first:border-t-0 first:pt-0" x-data="{ open: false }">
                            <p class="num m-0 flex flex-wrap gap-x-5 gap-y-1 font-mono text-[14px]">
                                <span class="text-ink">{{ $transmission['at'] }}</span>
                                <span class="text-ink-3">{{ $transmission['ago'] }}</span>
                                <span><span class="{{ \App\Enums\Channel::Temperature->textClass() }}">{{ \App\Enums\Channel::Temperature->code() }}</span> {{ \App\Enums\Channel::Temperature->format($transmission['t']) }} {{ \App\Enums\Channel::Temperature->unit() }}</span>
                                <span><span class="{{ \App\Enums\Channel::Humidity->textClass() }}">{{ \App\Enums\Channel::Humidity->code() }}</span> {{ \App\Enums\Channel::Humidity->format($transmission['h']) }} {{ \App\Enums\Channel::Humidity->unit() }}</span>
                                <span><span class="{{ \App\Enums\Channel::Pressure->textClass() }}">{{ \App\Enums\Channel::Pressure->code() }}</span> {{ \App\ValueObject\Figure::format($transmission['p'], 1) }} {{ \App\Enums\Channel::Pressure->unit() }}</span>
                            </p>
                            <button
                                type="button"
                                x-on:click="open = ! open"
                                aria-controls="packet-{{ $transmission['timestamp'] }}"
                                x-bind:aria-expanded="open ? 'true' : 'false'"
                                aria-expanded="false"
                                class="mt-2 flex cursor-pointer items-center gap-1.5 rounded-md font-mono text-[12.5px] text-ink-3 hover:text-ink"
                            >
                                <svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" class="transition-transform" x-bind:class="{ '-rotate-90': ! open }"><path d="M3 5.5 7 9.5 11 5.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                JSON
                            </button>
                            <pre id="packet-{{ $transmission['timestamp'] }}" x-bind:class="{ hidden: ! open }" class="m-0 mt-2 overflow-x-auto rounded-md bg-bg px-3 py-2 font-mono text-[12.5px] leading-relaxed text-ink-2">{{ \App\ValueObject\PacketJson::format($transmission['packet']) }}</pre>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        @if ($report !== null)
            <div class="rounded-[10px] border border-line bg-screen p-5 sm:p-6" aria-label="{{ __('charts.station.report') }}">
                <p class="label-mono m-0">{{ __('charts.station.report_at', ['at' => $report['at']]) }}</p>
                <dl class="num m-0 mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 font-mono text-[14px]">
                    @foreach (array_filter([
                        'firmware' => $report['firmware'],
                        'board' => $report['board'],
                        'uptime' => $report['uptime'],
                        'last_reset' => $report['resetReason'],
                        'network' => $report['network'],
                        'rssi' => \App\ValueObject\Figure::withMinus($report['rssi']).' dBm',
                        'heap_free' => \App\ValueObject\Figure::format($report['heapFree'] / 1024, 0).' kB',
                        'heap_lowest' => \App\ValueObject\Figure::format($report['heapMin'] / 1024, 0).' kB',
                        'buffered' => trans_choice('charts.station.windows', $report['buffered']),
                        'failed_uploads' => __('charts.station.in_a_row', ['count' => $report['uploadFailures']]),
                        'network_switches' => $report['switches'],
                        'clock_drift' => $report['clockDrift'],
                        'clock_drift_worst' => $report['clockDriftWorst'],
                        'clock_synced' => $report['clockSynced'],
                    ], fn (mixed $value): bool => $value !== null) as $name => $value)
                        <dt class="text-ink-3">{{ __('charts.station.rows.'.$name) }}</dt>
                        <dd class="m-0 text-ink">{{ $value }}</dd>
                    @endforeach
                </dl>
            </div>
        @endif
    </section>
@endif
