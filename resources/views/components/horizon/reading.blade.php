{{-- One figure in the readings row: icon and value, the 24 h line in a 0-100 box, the day's range. --}}
@props([
    'icon',
    'label',
    'value',
    'unit' => null,
    'trace' => null,
    'silent' => false,
])

<div class="hz-reading" @if ($silent) data-silent @endif>
    <dt class="sr-only">{{ $label }}</dt>
    <dd title="{{ $label }}">
        <x-horizon.reading-icon :name="$icon" />
        <span class="hz-fig">{{ $value }}</span>@if ($unit !== null)<span class="hz-unit">{{ $unit }}</span>@endif
    </dd>
    @if ($trace !== null)
        <svg class="hz-spark" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="{{ $trace }}" /></svg>
    @endif
    @if ($slot->isNotEmpty())
        <p class="hz-reading-note">{{ $slot }}</p>
    @endif
</div>
