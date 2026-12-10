@php($page ??= 'overview')
{{-- The menu folds behind a button on phones. Alpine owns the open state; wire:ignore.self keeps a poll's morph off its attributes. --}}
<span hidden data-rain-state="{{ $this->rainIntensity?->value ?? 'none' }}" data-fall-state="{{ $this->precipitationForm?->value ?? 'rain' }}" data-wind-state="{{ $this->windIntensity?->value ?? 'calm' }}"></span>
<div class="hz-nav hz-gutter" x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <a href="{{ $this->pageUrl('overview') }}" class="hz-brand" aria-label="{{ __('site.nav.brand') }}"><b>{{ __('site.name') }}</b><span>{{ __('site.place') }}</span></a>
    <button
        type="button"
        wire:ignore.self
        class="hz-burger hz-glass"
        x-on:click="open = ! open"
        aria-controls="site-menu"
        aria-expanded="false"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        aria-label="{{ __('site.nav.menu') }}"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path x-show="! open" d="M4 7h16M4 12h16M4 17h16" />
            <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
    <nav id="site-menu" aria-label="{{ __('site.nav.main') }}" class="hz-menu" wire:ignore.self x-bind:class="{ 'is-open': open }">
        <ul class="hz-links">
            @foreach (['overview', 'charts', 'comparison'] as $link)
                <li><a href="{{ $this->pageUrl($link) }}" @if ($page === $link) aria-current="page" @endif>{{ __('site.nav.'.$link) }}</a></li>
            @endforeach
        </ul>
        @if ($this->hasSensorChoice)
            <label class="hz-sensor-pick">
                <span>{{ __('site.nav.sensor') }}</span>
                <select wire:model.live="sensor" class="hz-select cursor-pointer" aria-label="{{ __('site.nav.choose_sensor') }}">
                    @foreach ($this->sensors as $option)
                        <option value="{{ $option->slug }}">{{ $option->name }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        @if ($this->measuredAt !== null)
            <p
                wire:key="newest-{{ $this->newestMeasurement->timestamp }}"
                @class(['hz-live hz-glass arrival', 'just-arrived' => $readingArrived ?? false])
                @if ($this->isSilent) data-silent @endif
                title="{{ __('site.nav.newest_reading') }}"
            >
                <i aria-hidden="true"></i>
                <span>{{ __($this->isSilent ? 'site.nav.silent' : 'site.nav.live', ['ago' => $this->measuredAgo]) }}</span>
                <small>{{ $this->measuredAt }}</small>
            </p>
        @endif
        <ul class="hz-langs" aria-label="{{ __('site.nav.language') }}">
            @foreach (\App\Enums\Locale::cases() as $locale)
                <li><a href="{{ $this->pageUrl($page, $locale) }}" hreflang="{{ $locale->value }}" lang="{{ $locale->value }}" title="{{ $locale->nativeName() }}" @if ($locale === \App\Enums\Locale::current()) aria-current="true" @endif>{{ $locale->code() }}</a></li>
            @endforeach
        </ul>
    </nav>
</div>
