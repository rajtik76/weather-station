{{-- Public page: a blurred circle, no marker, no exact spot. --}}
@php($location = $this->approximateLocation)
<x-horizon.section aria-labelledby="where-h">
    <x-horizon.heading id="where-h">{{ __('overview.location.heading') }}</x-horizon.heading>
    <p class="hz-lede">{{ __('overview.location.lede', ['radius' => \App\ValueObject\Figure::format($location['radius'], 0)]) }}</p>
    <div class="hz-card mt-10 overflow-hidden p-0!">
        <div
            wire:ignore
            data-station-map
            data-lat="{{ $location['lat'] }}"
            data-lng="{{ $location['lng'] }}"
            data-radius="{{ $location['radius'] }}"
            class="h-64 sm:h-80"
            role="img"
            aria-label="{{ __('overview.location.map') }}"
        ></div>
    </div>
</x-horizon.section>
