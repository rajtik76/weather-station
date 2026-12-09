@props(['year'])

<footer class="hz-footer">
    <div class="hz-wrap hz-gutter">
        {{ $slot }}
        <p class="hz-sign">{{ __('site.footer.sign') }}</p>
        <div class="mt-4 grid gap-4 md:grid-cols-[1fr_auto] md:items-end">
            <div class="max-w-[60ch]">
                <p class="m-0 text-ink-2">{{ __('site.footer.about') }}</p>
                <p class="m-0 mt-1">{{ __('site.footer.reference') }}</p>
            </div>
            <p class="m-0 flex flex-wrap items-center gap-x-4 gap-y-1 text-[14px]">
                <span class="inline-flex items-center gap-2.5">© {{ $year }} <a class="link-ink inline-flex items-center gap-2.5" href="https://rajtik.com">{{ __('site.footer.made_by') }} <img src="{{ asset('images/brand/rajtmajer-wordmark-white.svg') }}" alt="Vladislav Rajtmajer" width="439" height="121" class="h-5 w-auto"></a></span>
                <a class="link-ink" href="https://github.com/rajtik76/weather-station">{{ __('site.footer.source') }}</a>
            </p>
        </div>
    </div>
</footer>
