{{-- Instrument Serif: 7-1 and 1-2 nearly touch. --}}
@props(['value'])
{!! preg_replace('/(?<=7)1|(?<=1)2/', '<span class="hz-kern">$0</span>', e($value)) !!}
