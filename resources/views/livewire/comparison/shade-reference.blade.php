<section class="mt-12 max-w-3xl" aria-labelledby="shade-reference-h">
    <p class="label-mono m-0 mb-2">{{ __('comparison.shade_reference.kicker') }}</p>
    <h2 id="shade-reference-h" class="m-0 font-display text-[26px] font-semibold">{{ __('comparison.shade_reference.heading') }}</h2>
    <p class="mt-3 text-[15px] leading-relaxed text-ink-2">{{ __('comparison.shade_reference.distance') }}</p>
    <p class="mt-3 text-[15px] leading-relaxed text-ink-2">{{ __('comparison.shade_reference.offset') }}</p>
    <ul class="mt-3 list-disc space-y-2 pl-5 text-[15px] leading-relaxed text-ink-2">
        <li>{{ __('comparison.shade_reference.first_anchor', ['lux' => \App\ValueObject\Figure::format(\App\ValueObject\ShadeReference::SHADED_LUX, 0)]) }}</li>
        <li>{{ __('comparison.shade_reference.second_anchor') }}</li>
        <li>{{ __('comparison.shade_reference.line') }}</li>
        <li>{{ __('comparison.shade_reference.outside') }}</li>
        <li>{{ __('comparison.shade_reference.no_anchors') }}</li>
    </ul>
    <p class="mt-3 text-[15px] leading-relaxed text-ink-2">{{ __('comparison.shade_reference.fitting') }}</p>
    <p class="mt-3 text-[14px] leading-relaxed text-ink-3">{{ __('comparison.shade_reference.assumption') }}</p>
</section>
