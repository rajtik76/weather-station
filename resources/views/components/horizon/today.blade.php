{{-- The clock of the sky; hero.js keeps it and sets data-mode while the day plays or is scrubbed. --}}
<p class="hz-today" data-clock wire:ignore>
    <span class="hz-today-time" data-time></span>
    <span class="hz-today-date"><span data-weekday></span> <span data-date></span></span>
    <span class="hz-today-place">{{ __('site.place') }}<span class="hz-today-lapse">{{ __('site.today.time_lapse') }}</span></span>
    <span class="hz-today-holiday" data-holiday-name hidden></span>
</p>
