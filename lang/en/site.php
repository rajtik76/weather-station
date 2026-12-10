<?php

declare(strict_types=1);

return [
    'name' => 'Balcony Station',
    'place' => 'Plzeň',
    'description' => 'Temperature, humidity and pressure from a balcony in Plzeň. A project to estimate outdoor air temperature by correcting radiation shield heating, using ČHMÚ Plzeň-Mikulka as a reference.',
    'og_image_alt' => 'Balcony Station over an engraved Plzeň skyline in the afternoon sun',
    'skip_to_content' => 'Skip to content',
    'just_now' => 'just now',

    'nav' => [
        'brand' => 'Balcony Station, overview',
        'menu' => 'Menu',
        'main' => 'Main',
        'overview' => 'Overview',
        'charts' => 'Charts',
        'comparison' => 'Reference',
        'sensor' => 'Sensor',
        'choose_sensor' => 'Choose a sensor',
        'language' => 'Language',
        'newest_reading' => 'Newest reading from the station',
        'live' => 'Live, :ago',
        'silent' => 'Silent, :ago',
    ],

    'footer' => [
        'sign' => 'Balcony Station, an east-facing balcony in Plzeň.',
        'about' => 'A balcony weather station in Plzeň, working towards a more accurate estimate of outdoor air temperature.',
        'reference' => 'Temperature reference for the correction: ČHMÚ Plzeň-Mikulka. Open data from the Czech Hydrometeorological Institute, licensed CC BY 4.0.',
        'skyline' => 'Skyline drawn after :photo by Karel Basta, licensed :licence.',
        'skyline_photo' => 'a photo',
        'made_by' => 'Made by',
        'source' => 'Source on GitHub',
    ],

    'today' => [
        'time_lapse' => ', time lapse',
    ],

    'day_bar' => [
        'play' => 'Play the day',
        'pause' => 'Pause',
        'time_of_day' => 'Time of day in Plzeň',
        'sunrise' => 'Sunrise',
        'sunset' => 'Sunset',
        'back_to_now' => 'Back to now',
    ],

    'preview' => [
        'title' => 'Preview controls, not shown in production',
        'day' => 'Day',
        'holiday' => 'Holiday',
        'today' => "Today's date",
        'as_detected' => 'As detected',
        'rain' => 'Rain',
        'none' => 'None',
        'light_rain' => 'Light rain',
        'heavy_rain' => 'Heavy rain',
        'falls_as' => 'Falls as',
        'sleet' => 'Sleet',
        'snow' => 'Snow',
        'wind' => 'Wind',
        'calm' => 'Calm',
        'breeze' => 'Breeze',
        'strong_wind' => 'Strong wind',
    ],

    'channels' => [
        't' => 'Temperature',
        'h' => 'Humidity',
        'p' => 'Pressure, MSL',
        'n' => 'Noise, LAeq',
        'l' => 'Light',
    ],

    'strip' => [
        'history' => ':label history',
        'show' => 'Show :label',
        'hide' => 'Hide :label',
    ],
];
