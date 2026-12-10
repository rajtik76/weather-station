<?php

declare(strict_types=1);

return [
    'site_name' => 'Balkonová stanice',
    'range' => ':from až :to',
    'not_available' => 'bez dat',

    'channels' => [
        'temperature' => 'Teplota',
        'shade_estimate' => 'Odhad ve stínu',
        'humidity' => 'Vlhkost',
        'dew_point' => 'Rosný bod',
        'pressure' => 'Tlak přepočtený na hladinu moře',
        'light' => 'Světlo',
        'minimum' => ':label, minimum',
        'maximum' => ':label, maximum',
    ],

    'comparison' => [
        'reference' => 'Stínová reference − odhad ve stínu',
        'mikulka' => 'Mikulka − odhad ve stínu',
        'improvement' => 'Zlepšení oproti používanému modelu',
    ],

    'preview' => [
        'light' => [
            'rain' => 'Slabý déšť, náhled',
            'sleet' => 'Slabý déšť se sněhem, náhled',
            'snow' => 'Slabé sněžení, náhled',
        ],
        'heavy' => [
            'rain' => 'Silný déšť, náhled',
            'sleet' => 'Silný déšť se sněhem, náhled',
            'snow' => 'Silné sněžení, náhled',
        ],
        'breeze' => 'Vánek, náhled',
        'strong' => 'Silný vítr, náhled',
    ],

    'sky' => [
        'night' => 'Noc',
        'dawn' => 'Svítání',
        'dusk' => 'Soumrak',
        'sunrise' => 'Východ slunce',
        'sunset' => 'Západ slunce',
        'daylight' => 'Den',
        'sun_up' => 'Slunce :degrees nad obzorem na :direction',
        'sun_down' => 'Slunce :degrees pod obzorem',
        'moon_up' => 'Měsíc :degrees nad obzorem na :direction, :phase',
        'moon_down' => ':phase, Měsíc pod obzorem',
        'moon_rises' => ', vychází v :time',
        'moon_lit' => ':phase, osvětleno :percent %',
        'compass' => [
            'north' => 'severu',
            'north-east' => 'severovýchodě',
            'east' => 'východě',
            'south-east' => 'jihovýchodě',
            'south' => 'jihu',
            'south-west' => 'jihozápadě',
            'west' => 'západě',
            'north-west' => 'severozápadě',
        ],
        'moon_phases' => [
            'new' => 'Nov',
            'waxing-crescent' => 'Dorůstající srpek',
            'first-quarter' => 'První čtvrť',
            'waxing-gibbous' => 'Dorůstající Měsíc',
            'full' => 'Úplněk',
            'waning-gibbous' => 'Couvající Měsíc',
            'last-quarter' => 'Poslední čtvrť',
            'waning-crescent' => 'Ubývající srpek',
        ],
    ],

    'holiday_night_hint' => 'Ohňostroj uvidíte po setmění. Stiskněte tlačítko „Přehrát den“.',

    'new_year_sign' => 'Šťastný nový rok :year',

    'holidays' => [
        'new-year' => 'Nový rok, Den obnovy samostatného českého státu',
        'epiphany' => 'Tři králové',
        'labour-day' => 'Svátek práce',
        'victory-day' => 'Den vítězství',
        'cyril-methodius' => 'Den slovanských věrozvěstů Cyrila a Metoděje',
        'jan-hus' => 'Den upálení mistra Jana Husa',
        'statehood' => 'Den české státnosti',
        'independence' => 'Den vzniku samostatného československého státu',
        'freedom' => 'Den boje za svobodu a demokracii',
        'christmas-eve' => 'Štědrý den',
        'christmas-day' => '1. svátek vánoční',
        'st-stephen' => '2. svátek vánoční',
        'good-friday' => 'Velký pátek',
        'easter-monday' => 'Velikonoční pondělí',
        'advent-1' => '1. neděle adventní',
        'advent-2' => '2. neděle adventní',
        'advent-3' => '3. neděle adventní',
        'advent-4' => '4. neděle adventní',
    ],
];
