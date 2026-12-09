@php($report = $this->stationReport)
<ul class="hz-status" aria-label="{{ __('overview.status.label') }}">
    <li>{{ __('overview.status.station') }} <b>{{ __($this->isSilent ? 'overview.status.silent' : 'overview.status.online') }}</b></li>
    @if ($this->measuredAt !== null)
        <li>{{ __('overview.status.last_reading') }} <b>{{ $this->measuredAt }}</b></li>
    @endif
    @if ($report !== null)
        <li>{{ __('overview.status.firmware') }} <b>{{ $report['firmware'] }}</b></li>
        <li>{{ __('overview.status.wifi') }} <b>{{ \App\ValueObject\Figure::withMinus($report['rssi']) }} dBm</b></li>
        <li>{{ __('overview.status.uptime') }} <b>{{ $report['uptime'] }}</b></li>
        <li>{!! __('overview.status.buffered', ['buffered' => '<b>'.e($report['buffered']).'</b>', 'failed' => '<b>'.e($report['uploadFailures']).'</b>']) !!}</li>
        <li><a class="link-ink" href="{{ $this->pageUrl('charts') }}#station">{{ __('overview.status.report', ['at' => $report['at']]) }}</a></li>
    @endif
    <li>{!! __('overview.status.cadence', ['sample' => '<b>30 s</b>', 'upload' => '<b>10 min</b>']) !!}</li>
</ul>
