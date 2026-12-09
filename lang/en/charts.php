<?php

declare(strict_types=1);

return [
    'title' => 'Balcony Station Charts',
    'heading' => 'Charts',
    'intro' => 'Sensor measurements and the calculated shade temperature on one shared timebase. Drag across a strip to zoom in, or move the window along the whole record above the strips.',
    'range' => 'Range',
    'records' => '{1} record|[0,*] records',
    'reset_zoom' => 'Reset zoom',

    'strips' => [
        'channels' => 'Channels',
        'whole_record' => 'Whole record',
        'navigator' => 'The whole record, with the shown window marked. Drag its edges to move through time.',
        'empty' => 'Nothing in this range',
        'empty_note' => 'No reading was recorded between :from and :to. Pick a wider range, or reset the zoom.',
        'temperature_humidity' => 'Temperature and humidity',
        'dew_point' => 'Dew point',
        'shade_estimate' => 'Shade estimate',
        'shade_note' => 'The shade estimate uses the shield correction. Gaps indicate an unavailable estimate.',
        'noise' => 'Noise',
        'noise_band' => 'LA90 to LA10',
        'spectrum' => 'Noise spectrum',
        'spectrum_range' => 'Third-octave spectrum, 25 Hz to 8 kHz',
        'spectrum_marks' => 'Rain marked above, wind below, bold when strong',
        'light_in_shield' => 'Light in the shield',
        'light_scale' => 'Light scale',
        'light_scales' => [
            'log' => 'Log',
            'linear' => 'Linear',
        ],
    ],

    'station' => [
        'heading' => 'Station',
        'transmissions' => 'Last transmissions',
        'last_windows' => 'Last :count windows · when they arrived',
        'report' => 'Station report',
        'report_at' => 'Report · :at',
        'rows' => [
            'firmware' => 'firmware',
            'board' => 'board',
            'uptime' => 'uptime',
            'last_reset' => 'last reset',
            'network' => 'network',
            'rssi' => 'RSSI',
            'heap_free' => 'heap free',
            'heap_lowest' => 'heap lowest',
            'buffered' => 'buffered',
            'failed_uploads' => 'failed uploads',
            'network_switches' => 'network switches',
            'clock_drift' => 'clock drift',
            'clock_drift_worst' => 'clock drift worst',
            'clock_synced' => 'clock synced',
        ],
        'windows' => '{1} :count window|[0,*] :count windows',
        'in_a_row' => ':count in a row',
        'networks' => [
            'primary' => 'primary',
            'backup' => 'backup',
        ],
        'drift_over' => ':drift in :duration',
    ],
];
