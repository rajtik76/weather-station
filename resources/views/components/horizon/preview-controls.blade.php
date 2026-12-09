{{-- Outside production only: previews any day, a holiday, rain, snow or wind on the sky. The page data stays real. --}}
<div class="hz-mock" wire:ignore>
    <p>{{ __('site.preview.title') }}</p>
    <label>{{ __('site.preview.day') }} <input type="date" class="hz-select" data-day-pick></label>
    <label>{{ __('site.preview.holiday') }} <select class="hz-select" data-holiday-pick><option value="">{{ __('site.preview.today') }}</option></select></label>
    <label>{{ __('site.preview.rain') }}
        <select class="hz-select" data-rain-pick>
            <option value="detected">{{ __('site.preview.as_detected') }}</option>
            <option value="none">{{ __('site.preview.none') }}</option>
            <option value="light">{{ __('site.preview.light_rain') }}</option>
            <option value="heavy">{{ __('site.preview.heavy_rain') }}</option>
        </select>
    </label>
    <label>{{ __('site.preview.falls_as') }}
        <select class="hz-select" data-fall-pick>
            <option value="detected">{{ __('site.preview.as_detected') }}</option>
            <option value="rain">{{ __('site.preview.rain') }}</option>
            <option value="sleet">{{ __('site.preview.sleet') }}</option>
            <option value="snow">{{ __('site.preview.snow') }}</option>
        </select>
    </label>
    <label>{{ __('site.preview.wind') }}
        <select class="hz-select" data-wind-pick>
            <option value="detected">{{ __('site.preview.as_detected') }}</option>
            <option value="calm">{{ __('site.preview.calm') }}</option>
            <option value="breeze">{{ __('site.preview.breeze') }}</option>
            <option value="strong">{{ __('site.preview.strong_wind') }}</option>
        </select>
    </label>
    <p class="hz-mock-hint" data-holiday-hint hidden></p>
</div>
