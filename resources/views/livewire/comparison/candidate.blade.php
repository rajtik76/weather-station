@if ($candidate?->isValidating())
    <div class="mt-6 max-w-xl rounded-[10px] border border-line bg-screen px-5 py-4">
        <p class="label-mono m-0 mb-2">{{ __('comparison.candidate.kicker') }}</p>
        <p class="m-0 font-display text-[22px] font-semibold text-ch2">{{ __('comparison.candidate.heading', ['id' => $candidate->id]) }}</p>
        <p class="m-0 mt-2 text-[14px] leading-relaxed text-ink-2">{{ __('comparison.candidate.schedule', [
            'trained_from' => \App\ValueObject\LocalTime::of($candidate->trained_from)->day(),
            'trained_until' => \App\ValueObject\LocalTime::of($candidate->trained_until - 1)->day(),
            'validating_from' => \App\ValueObject\LocalTime::of($candidate->trained_until)->day(),
            'validating_until' => \App\ValueObject\LocalTime::of($candidate->validated_until - 1)->day(),
            'decided' => \App\ValueObject\LocalTime::of($candidate->validated_until)->stamp(),
        ]) }}</p>
    </div>
@endif
