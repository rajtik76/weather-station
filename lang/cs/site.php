<?php

declare(strict_types=1);

return [
    'name' => 'Balkonová stanice',
    'place' => 'Plzeň',
    'description' => 'Teplota, vlhkost a tlak z balkonu v Plzni. Projekt odhaduje skutečnou teplotu venkovního vzduchu tak, že odečítá ohřev radiačního krytu. Jako reference slouží stanice ČHMÚ Plzeň-Mikulka.',
    'og_image_alt' => 'Balkonová stanice nad rytinou Plzně v odpoledním slunci',
    'skip_to_content' => 'Přeskočit na obsah',
    'just_now' => 'právě teď',

    'nav' => [
        'brand' => 'Balkonová stanice, přehled',
        'menu' => 'Menu',
        'main' => 'Hlavní',
        'overview' => 'Přehled',
        'charts' => 'Grafy',
        'comparison' => 'Reference',
        'sensor' => 'Senzor',
        'choose_sensor' => 'Vyberte senzor',
        'language' => 'Jazyk',
        'newest_reading' => 'Nejnovější měření ze stanice',
        'live' => 'Živě, :ago',
        'silent' => 'Mlčí, :ago',
    ],

    'footer' => [
        'sign' => 'Balkonová stanice na východním balkonu v Plzni.',
        'about' => 'Meteostanice na plzeňském balkonu, která se snaží co nejpřesněji odhadnout teplotu venkovního vzduchu.',
        'reference' => 'Teplotní reference pro korekci: ČHMÚ Plzeň-Mikulka. Otevřená data Českého hydrometeorologického ústavu pod licencí CC BY 4.0.',
        'skyline' => 'Panorama města nakreslené podle :photo Karla Basty pod licencí :licence.',
        'skyline_photo' => 'fotografie',
        'made_by' => 'Autor',
        'source' => 'Zdrojový kód na GitHubu',
    ],

    'today' => [
        'time_lapse' => ', časosběr',
    ],

    'day_bar' => [
        'play' => 'Přehrát den',
        'pause' => 'Pozastavit',
        'time_of_day' => 'Denní doba v Plzni',
        'sunrise' => 'Východ slunce',
        'sunset' => 'Západ slunce',
        'back_to_now' => 'Zpět na aktuální čas',
    ],

    'preview' => [
        'title' => 'Ovládání náhledu, v produkci se nezobrazuje',
        'day' => 'Den',
        'holiday' => 'Svátek',
        'today' => 'Dnešní datum',
        'as_detected' => 'Podle detekce',
        'rain' => 'Déšť',
        'none' => 'Žádný',
        'light_rain' => 'Slabý déšť',
        'heavy_rain' => 'Silný déšť',
        'falls_as' => 'Padá',
        'sleet' => 'Déšť se sněhem',
        'snow' => 'Sníh',
        'wind' => 'Vítr',
        'calm' => 'Bezvětří',
        'breeze' => 'Vánek',
        'strong_wind' => 'Silný vítr',
    ],

    'channels' => [
        't' => 'Teplota',
        'h' => 'Vlhkost',
        'p' => 'Tlak přepočtený na hladinu moře',
        'n' => 'Hluk, LAeq',
        'l' => 'Světlo',
    ],

    'strip' => [
        'history' => 'Historie: :label',
        'show' => 'Zobrazit: :label',
        'hide' => 'Skrýt: :label',
    ],
];
