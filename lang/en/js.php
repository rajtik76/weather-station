<?php

declare(strict_types=1);

return [
    'site_name' => 'Balcony Station',
    'range' => ':from to :to',
    'not_available' => 'n/a',

    'channels' => [
        'temperature' => 'Temperature',
        'shade_estimate' => 'Shade estimate',
        'humidity' => 'Humidity',
        'dew_point' => 'Dew point',
        'pressure' => 'Pressure, MSL',
        'light' => 'Light',
        'minimum' => ':label minimum',
        'maximum' => ':label maximum',
    ],

    'comparison' => [
        'reference' => 'Shade reference − shade estimate',
        'mikulka' => 'Mikulka − shade estimate',
        'improvement' => 'Improvement over the model in use',
    ],

    'preview' => [
        'light' => [
            'rain' => 'Light rain, preview',
            'sleet' => 'Light sleet, preview',
            'snow' => 'Light snow, preview',
        ],
        'heavy' => [
            'rain' => 'Heavy rain, preview',
            'sleet' => 'Heavy sleet, preview',
            'snow' => 'Heavy snow, preview',
        ],
        'breeze' => 'Breeze, preview',
        'strong' => 'Strong wind, preview',
    ],

    'sky' => [
        'night' => 'Night',
        'dawn' => 'Dawn',
        'dusk' => 'Dusk',
        'sunrise' => 'Sunrise',
        'sunset' => 'Sunset',
        'daylight' => 'Daylight',
        'sun_up' => 'Sun :degrees up in the :direction',
        'sun_down' => 'Sun :degrees below the horizon',
        'moon_up' => 'Moon :degrees up in the :direction, :phase',
        'moon_down' => ':phase, moon below the horizon',
        'moon_rises' => ', rises :time',
        'moon_lit' => ':phase, :percent % lit',
        'compass' => [
            'north' => 'north',
            'north-east' => 'north-east',
            'east' => 'east',
            'south-east' => 'south-east',
            'south' => 'south',
            'south-west' => 'south-west',
            'west' => 'west',
            'north-west' => 'north-west',
        ],
        'moon_phases' => [
            'new' => 'New moon',
            'waxing-crescent' => 'Waxing crescent',
            'first-quarter' => 'First quarter',
            'waxing-gibbous' => 'Waxing gibbous',
            'full' => 'Full moon',
            'waning-gibbous' => 'Waning gibbous',
            'last-quarter' => 'Last quarter',
            'waning-crescent' => 'Waning crescent',
        ],
    ],

    'holiday_night_hint' => 'Fireworks show after dark, press Play the day.',

    'new_year_sign' => 'Happy New Year :year',

    'holidays' => [
        'new-year' => "New Year's Day, Restoration Day of the Czech State",
        'epiphany' => "Three Kings' Day",
        'labour-day' => 'May Day',
        'victory-day' => 'Victory Day',
        'cyril-methodius' => 'Saints Cyril and Methodius Day',
        'jan-hus' => 'Jan Hus Day',
        'statehood' => 'St. Wenceslas Day, Czech Statehood Day',
        'independence' => 'Independent Czechoslovak State Day',
        'freedom' => 'Struggle for Freedom and Democracy Day',
        'christmas-eve' => 'Christmas Eve',
        'christmas-day' => 'Christmas Day',
        'st-stephen' => "St. Stephen's Day",
        'good-friday' => 'Good Friday',
        'easter-monday' => 'Easter Monday',
        'advent-1' => 'First Sunday of Advent',
        'advent-2' => 'Second Sunday of Advent',
        'advent-3' => 'Third Sunday of Advent',
        'advent-4' => 'Fourth Sunday of Advent',
    ],
];
