<x-horizon.page compact :year="$this->currentYear">
    <x-slot:hero>
        @include('livewire.overview.header', ['page' => 'comparison'])
    </x-slot:hero>

    <div class="page-wrap pt-10 sm:pt-14">
        <section aria-labelledby="comparison-h">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div>
                    <p class="label-mono m-0 mb-2">{{ __('comparison.kicker') }}</p>
                    <h1 id="comparison-h" class="m-0 font-display text-[30px] leading-tight font-semibold sm:text-[38px]">{{ __('comparison.heading') }}</h1>
                </div>
                <div class="flex items-end gap-2" role="group" aria-label="{{ __('comparison.date_group') }}">
                    <flux:button wire:click="moveDay(-1)" :disabled="$this->day->date === \App\ValueObject\ComparisonDay::earliest()" :aria-label="__('comparison.previous_day')">←</flux:button>
                    <flux:input type="date" wire:model.change.live="date" :label="__('comparison.date')" :min="\App\ValueObject\ComparisonDay::earliest()" :max="\App\ValueObject\ComparisonDay::today()" />
                    <flux:button wire:click="moveDay(1)" :disabled="$this->day->date === \App\ValueObject\ComparisonDay::today()" :aria-label="__('comparison.next_day')">→</flux:button>
                </div>
            </div>
            <p class="mt-4 max-w-3xl text-[15px] leading-relaxed text-ink-2">{{ __('comparison.intro') }} <a href="#shade-reference-h" class="link-ink">{{ __('comparison.how_it_works') }}</a>.</p>
            @include('livewire.comparison.candidate', ['candidate' => $this->latestCandidate])
            <div data-chart-rows="[]" data-comparison-rows="{{ json_encode($this->comparisonRows) }}" hidden></div>
            <div class="mt-6 rounded-[10px] border border-line bg-screen px-3 py-5 sm:px-5" wire:loading.class="opacity-60" wire:target="date,moveDay,sensor">
                <x-channel-strip key="comparison" :label="__('comparison.strip')" channel="°C" height="h-72 sm:h-96">
                    <span class="flex flex-wrap items-center gap-x-5 gap-y-1 text-ink-2">
                        <span class="flex items-center gap-2"><span class="swatch bg-ch3" aria-hidden="true"></span>{{ __('comparison.legend_reference') }}</span>
                        <span class="flex items-center gap-2"><span class="swatch bg-ref" aria-hidden="true"></span>{{ __('comparison.legend_mikulka') }}</span>
                    </span>
                </x-channel-strip>
                @if (! collect($this->comparisonRows)->contains(fn (array $row): bool => $row[1] !== null && ($row[2] !== null || $row[4] !== null)))
                    <p class="m-0 py-4 text-center text-[15px] text-ink-2">{{ __('comparison.no_day_matches') }}</p>
                @endif
            </div>
            <p class="mt-3 text-[13px] leading-relaxed text-ink-3">{{ __('comparison.day_note') }}</p>
            @if ($this->dayCandidate && collect($this->comparisonRows)->contains(fn (array $row): bool => $row[1] !== null && $row[3] !== null && $row[4] !== null))
                <div class="mt-6 rounded-[10px] border border-line bg-screen px-3 py-5 sm:px-5" wire:loading.class="opacity-60" wire:target="date,moveDay,sensor">
                    <x-channel-strip key="improvement" :label="__('comparison.improvement_strip')" channel="°C" height="h-56 sm:h-72">
                        <span class="flex items-center gap-2 text-ink-2"><span class="swatch bg-ch2" aria-hidden="true"></span>{{ __('comparison.improvement_legend', ['id' => $this->dayCandidate->id, 'status' => __('comparison.history.statuses.'.$this->dayCandidate->status())]) }}</span>
                    </x-channel-strip>
                </div>
                <p class="mt-3 text-[13px] leading-relaxed text-ink-3">{{ __('comparison.improvement_note', ['id' => $this->dayCandidate->id]) }}</p>
            @endif
        </section>

        @include('livewire.comparison.shade-reference')

        @php($summary = $this->summary)
        <section class="mt-12" aria-labelledby="deviation-h">
            <p class="label-mono m-0 mb-2">{{ __('comparison.deviation.kicker') }}</p>
            <h2 id="deviation-h" class="m-0 font-display text-[26px] font-semibold">{{ __('comparison.deviation.heading') }}</h2>
            <p class="mt-3 text-[15px] text-ink-2">{{ __('comparison.deviation.count', ['count' => \App\ValueObject\Figure::format($summary['count'], 0)]) }}</p>
            @include('livewire.comparison.deviation-table', [
                'key' => 'deviation',
                'columns' => ['measured' => ['label' => __('comparison.deviation.shield_sensor'), 'class' => 'text-ch1'], 'estimated' => ['label' => __('comparison.deviation.shade_estimate'), 'class' => 'text-ref']],
                'deviations' => $summary,
            ])
            @if ($summary['count'] === 0)
                <p class="mt-4 text-[15px] text-ink-2">{{ __('comparison.deviation.no_matches') }}</p>
            @endif
            @if ($summary['unavailable'] > 0)
                <p class="mt-3 text-[13px] text-ink-3">{{ __('comparison.deviation.unavailable', ['count' => \App\ValueObject\Figure::format($summary['unavailable'], 0)]) }}</p>
            @endif
            <p class="mt-4 max-w-3xl text-[14px] leading-relaxed text-ink-3">{{ __('comparison.deviation.note') }}</p>
        </section>

        <section class="mt-12" aria-labelledby="model-history-h">
            <p class="label-mono m-0 mb-2">{{ __('comparison.history.kicker') }}</p>
            <h2 id="model-history-h" class="m-0 font-display text-[26px] font-semibold">{{ __('comparison.history.heading') }}</h2>
            @php($history = $this->modelHistory)
            @if ($history === [])
                <p class="mt-3 text-[15px] text-ink-2">{{ __('comparison.history.empty') }}</p>
            @else
                @include('livewire.comparison.model-history', ['rows' => $history])
                @if (! collect($history)->contains('in_use_now', true))
                    <p class="mt-4 text-[15px] text-ink-2">{{ __('comparison.history.none_in_use') }}</p>
                @endif
                <p class="mt-4 max-w-3xl text-[14px] leading-relaxed text-ink-3">{{ __('comparison.history.note') }}</p>
            @endif
        </section>
    </div>
</x-horizon.page>
