@php($summary = $this->referenceSummary)
<x-horizon.section aria-labelledby="reference-h">
    <x-horizon.heading id="reference-h">{{ __('overview.verdict.heading') }}</x-horizon.heading>
    <p class="hz-lede">{{ __('overview.verdict.lede') }}</p>
    @if ($summary['count'] === 0)
        <p class="hz-lede">{{ __('comparison.deviation.no_matches') }}</p>
    @else
        @php($largest = fn (array $deviation): ?float => $deviation['min'] === null || $deviation['max'] === null ? null : max(abs($deviation['min']), abs($deviation['max'])))
        <div class="hz-verdict">
            <x-horizon.verdict :title="__('comparison.deviation.rows.mae')" :estimate="$summary['estimated']['mae']" :sensor="$summary['measured']['mae']" />
            <x-horizon.verdict :title="__('comparison.deviation.rows.bias')" :estimate="$summary['estimated']['bias']" :sensor="$summary['measured']['bias']" signed />
            <x-horizon.verdict :title="__('overview.verdict.largest')" :estimate="$largest($summary['estimated'])" :sensor="$largest($summary['measured'])" />
        </div>
        <p class="hz-card-note">{{ __('overview.verdict.note', ['count' => \App\ValueObject\Figure::format($summary['count'], 0)]) }}</p>
    @endif
    <a class="hz-link" href="{{ $this->pageUrl('comparison') }}">{{ __('overview.verdict.open') }}</a>
</x-horizon.section>
