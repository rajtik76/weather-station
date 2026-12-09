<?php

declare(strict_types=1);

return [
    'hero' => [
        'waiting' => 'Waiting for the first reading.',
        'in_shield' => 'In the shield, right now',
        'in_shade' => 'In the shade, right now',
        'sensor_temperature' => 'Sensor temperature in Plzeň:',
        'shade_temperature' => 'Shade temperature in Plzeň:',
        'sensor_in_shield' => 'Sensor in the shield',
        'shield_correction' => 'Shield correction',
        'estimate_needs' => 'A valid calibration and light history are required.',
        'estimate_unavailable' => 'Shade estimate unavailable for this reading.',
        'sensor_steady' => 'Sensor steady.',
        'sensor_rising' => 'Sensor rising :value an hour.',
        'sensor_falling' => 'Sensor falling :value an hour.',
        'rain_intensity' => [
            'light' => 'light',
            'heavy' => 'heavy',
        ],
        'falling_now' => [
            'rain' => 'Raining now',
            'sleet' => 'Sleet now',
            'snow' => 'Snowing now',
        ],
        'windy_now' => 'Windy now',
        'strong_wind_now' => 'Strong wind now',
    ],

    'channels' => [
        'heading' => 'The rest of the balcony',
        'lede' => 'The last 24 hours in ten-minute windows, with the lowest and highest sample of the day.',
        'silent' => 'Missing from the newest window: the figure is the last one read.',
        'dew_point' => 'Dew point',
        'dew_point_note' => 'From the SHT4x temperature and humidity in the shield.',
        'notes' => [
            'h' => 'SHT4x, relative humidity.',
            'p' => 'BMP280 indoors, reduced to sea level.',
            'n' => 'INMP441 in the shield.',
            'n_rain' => 'INMP441 in the shield. Rain heard now.',
            'n_dry' => 'INMP441 in the shield. No rain heard.',
            'l' => 'VEML7700 in the shield, behind the louvers.',
        ],
    ],

    'about' => [
        'heading' => 'Measuring the air beyond the shield',
        'question' => 'How closely can this balcony station estimate outdoor air temperature after correcting for heating inside its radiation shield?',
        'station' => 'An ESP32 on an east-facing balcony in Plzeň records temperature and humidity with an SHT4x in a radiation shield, and pressure with a BMP280 indoors. It samples every 30 seconds and sends a ten-minute summary. Light and sound are recorded alongside these measurements.',
        'correction' => 'Every sunny morning the sun warms the shield and the sensor with it. The shade estimate subtracts that heating with a correction calibrated for this shield and its position on the balcony. It appears only when a valid calibration and enough light history are available.',
        'explore' => 'Explore the measurement history',
        'last_day' => 'Last 24 hours',
        'shade_estimate' => 'Shade estimate',
        'sensor_reading' => 'Sensor reading',
        'plot_label' => 'Temperature over the last 24 hours, between :min and :max :unit, now :now :unit.',
        'day_ago' => '24 h ago',
        'now' => 'now',
        'plot_note' => 'Measured inside the radiation shield, :unit. The shade estimate subtracts the modelled heating of the shield.',
        'compare' => 'Compare with the shade reference',
    ],

    'verdict' => [
        'heading' => 'Checked against a professional station',
        'lede' => "ČHMÚ Plzeň-Mikulka, about 3.5 km away, is the reference. The correction is fitted and judged against it, shifted by the balcony's own offset read while the shield stands in shade.",
        'largest' => 'Largest difference',
        'estimate' => 'Estimate',
        'sensor' => 'Sensor',
        'note' => 'Last 30 days, :count matched observations, station minus the shade reference.',
        'open' => 'Open the reference page',
    ],

    'location' => [
        'heading' => 'Where it is',
        'lede' => 'Plzeň-Slovany, within :radius m.',
        'map' => 'Map showing the approximate area the station reports from',
    ],

    'status' => [
        'label' => 'Station status',
        'station' => 'Station',
        'online' => 'online',
        'silent' => 'silent',
        'last_reading' => 'Last reading',
        'firmware' => 'Firmware',
        'wifi' => 'Wi-Fi',
        'uptime' => 'Uptime',
        'buffered' => 'Buffered :buffered, failed uploads :failed',
        'report' => 'Station report :at',
        'cadence' => 'Samples every :sample, uploads every :upload',
    ],

    'wiring' => [
        'title' => 'How the station is wired: SHT4x, VEML7700 and BMP280 on I2C, INMP441 on I2S, all wired to the ESP32-WROOM-32, which uploads over HTTPS to the Laravel API, PostgreSQL and this page.',
        'shield' => 'RADIATION SHIELD · OUTDOOR',
        'temperature_humidity' => 'Temperature, humidity',
        'light' => 'Light',
        'microphone' => 'MEMS microphone',
        'base_board' => 'BASE BOARD · INDOOR',
        'pressure' => 'Pressure',
        'sample' => 'sample every 30 s',
        'fold' => 'fold into 10 min',
        'server' => 'SERVER',
        'api' => 'validates, stores',
        'database' => 'readings, events',
        'dashboard' => 'Dashboard',
        'dashboard_note' => 'Livewire, this page',
        'caption' => "Signal path · each dot is data on the move, in its channel's colour",
    ],
];
