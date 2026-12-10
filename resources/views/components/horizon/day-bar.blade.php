<div class="hz-daybar hz-gutter" wire:ignore>
    <button class="hz-btn hz-play" data-play type="button" data-play-label="{{ __('site.day_bar.play') }}" data-pause-label="{{ __('site.day_bar.pause') }}" aria-pressed="false">
        <svg class="hz-i-play" viewBox="0 0 10 10" aria-hidden="true"><path d="M1.5,0.5 9.5,5 1.5,9.5Z" /></svg>
        <svg class="hz-i-pause" viewBox="0 0 10 10" aria-hidden="true"><path d="M1,0.5h3v9H1ZM6,0.5h3v9H6Z" /></svg>
        <span data-label>{{ __('site.day_bar.play') }}</span>
    </button>
    <span class="hz-now-slot">
        <button class="hz-btn hz-btn-icon" data-now type="button" title="{{ __('site.day_bar.back_to_now') }}" aria-label="{{ __('site.day_bar.back_to_now') }}" hidden>
            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3.2,4.6A6,6 0 1,1 2,8" /><path d="M2.2,1.6 3.2,4.6 6.3,3.9" /></svg>
        </button>
    </span>
    <div class="hz-track">
        <span class="hz-track-time" data-time></span>
        <div class="hz-track-rail" data-rail><input class="hz-scrub" data-scrub type="range" step="1" aria-label="{{ __('site.day_bar.time_of_day') }}"></div>
        <div class="hz-track-notes">
            <span>{{ __('site.day_bar.sunrise') }} <b data-sunrise></b></span>
            <span data-sun></span>
            <span>{{ __('site.day_bar.sunset') }} <b data-sunset></b></span>
        </div>
    </div>
</div>
