<?php

declare(strict_types=1);

return [
    'hero' => [
        'waiting' => 'Čekáme na první měření.',
        'in_shield' => 'V krytu, právě teď',
        'in_shade' => 'Ve stínu, právě teď',
        'sensor_temperature' => 'Teplota senzoru v Plzni:',
        'shade_temperature' => 'Teplota ve stínu v Plzni:',
        'sensor_in_shield' => 'Senzor v krytu',
        'shield_correction' => 'Korekce krytu',
        'estimate_needs' => 'Je potřeba platná kalibrace a historie osvětlení.',
        'estimate_unavailable' => 'Odhad ve stínu není pro toto měření k dispozici.',
        'sensor_steady' => 'Senzor beze změny.',
        'sensor_rising' => 'Senzor stoupá o :value za hodinu.',
        'sensor_falling' => 'Senzor klesá o :value za hodinu.',
        'rain_intensity' => [
            'light' => 'slabě',
            'heavy' => 'silně',
        ],
        'falling_now' => [
            'rain' => 'Právě prší',
            'sleet' => 'Právě padá déšť se sněhem',
            'snow' => 'Právě sněží',
        ],
        'windy_now' => 'Právě fouká',
        'strong_wind_now' => 'Právě fouká silný vítr',
    ],

    'channels' => [
        'heading' => 'Co dalšího balkon měří',
        'lede' => 'Posledních 24 hodin v desetiminutových oknech, s nejnižším a nejvyšším vzorkem dne.',
        'silent' => 'V nejnovějším okně chybí, zobrazená hodnota je poslední naměřená.',
        'dew_point' => 'Rosný bod',
        'dew_point_note' => 'Z teploty a vlhkosti, které měří SHT4x v krytu.',
        'notes' => [
            'h' => 'SHT4x, relativní vlhkost.',
            'p' => 'BMP280 v bytě, přepočteno na hladinu moře.',
            'n' => 'INMP441 v krytu.',
            'n_rain' => 'INMP441 v krytu. Právě je slyšet déšť.',
            'n_dry' => 'INMP441 v krytu. Déšť není slyšet.',
            'l' => 'VEML7700 v krytu, za lamelami.',
        ],
    ],

    'about' => [
        'heading' => 'Měříme vzduch, ne kryt',
        'question' => 'Jak přesně dokáže balkonová stanice odhadnout teplotu venkovního vzduchu, když odečte ohřev uvnitř svého radiačního krytu?',
        'station' => 'ESP32 na východním balkonu v Plzni měří teplotu a vlhkost čidlem SHT4x v radiačním krytu a tlak čidlem BMP280 v bytě. Vzorek bere každých 30 sekund a odesílá desetiminutový souhrn. K tomu zaznamenává i světlo a zvuk.',
        'correction' => 'Každé slunečné ráno slunce ohřeje kryt a s ním i senzor. Odhad ve stínu tenhle ohřev odečítá pomocí korekce kalibrované přímo pro tento kryt a jeho umístění na balkonu. Zobrazí se jen tehdy, když je k dispozici platná kalibrace a dost dat o osvětlení.',
        'explore' => 'Prozkoumat historii měření',
        'last_day' => 'Posledních 24 hodin',
        'shade_estimate' => 'Odhad ve stínu',
        'sensor_reading' => 'Hodnota senzoru',
        'plot_label' => 'Teplota za posledních 24 hodin, od :min do :max :unit, teď :now :unit.',
        'day_ago' => 'před 24 h',
        'now' => 'teď',
        'plot_note' => 'Měřeno uvnitř radiačního krytu, :unit. Odhad ve stínu odečítá modelovaný ohřev krytu.',
        'compare' => 'Porovnat se stínovou referencí',
    ],

    'verdict' => [
        'heading' => 'Ověřeno proti profesionální stanici',
        'lede' => 'Referencí je stanice ČHMÚ Plzeň-Mikulka, asi 3,5 km odtud. Korekce se podle ní ladí i hodnotí. Mikulku přitom posouvá vlastní odchylka balkonu, změřená ve chvílích, kdy je kryt ve stínu.',
        'largest' => 'Největší rozdíl',
        'estimate' => 'Odhad',
        'sensor' => 'Senzor',
        'note' => 'Posledních 30 dní, spárovaných měření: :count, stanice minus stínová reference.',
        'open' => 'Otevřít stránku s referencí',
    ],

    'location' => [
        'heading' => 'Kde stanice stojí',
        'lede' => 'Plzeň-Slovany, s přesností na :radius m.',
        'map' => 'Mapa s přibližnou oblastí, odkud stanice vysílá',
    ],

    'status' => [
        'label' => 'Stav stanice',
        'station' => 'Stanice',
        'online' => 'online',
        'silent' => 'mlčí',
        'last_reading' => 'Poslední měření',
        'firmware' => 'Firmware',
        'wifi' => 'Wi-Fi',
        'uptime' => 'Doba běhu',
        'buffered' => 'Čeká na odeslání :buffered, neúspěšná odeslání :failed',
        'report' => 'Hlášení stanice :at',
        'cadence' => 'Vzorek každých :sample, odeslání každých :upload',
    ],

    'wiring' => [
        'title' => 'Zapojení stanice: SHT4x, VEML7700 a BMP280 na sběrnici I2C, INMP441 na I2S, vše připojené k ESP32-WROOM-32. Ten přes HTTPS posílá data do Laravel API, PostgreSQL a na tuto stránku.',
        'shield' => 'RADIAČNÍ KRYT · VENKU',
        'temperature_humidity' => 'Teplota, vlhkost',
        'light' => 'Světlo',
        'microphone' => 'MEMS mikrofon',
        'base_board' => 'ZÁKLADNÍ DESKA · UVNITŘ',
        'pressure' => 'Tlak',
        'sample' => 'vzorek každých 30 s',
        'fold' => 'souhrn za 10 min',
        'server' => 'SERVER',
        'api' => 'ověří, uloží',
        'database' => 'měření, události',
        'dashboard' => 'Web',
        'dashboard_note' => 'Livewire, tato stránka',
        'caption' => 'Cesta signálu · každá tečka jsou data na cestě, v barvě svého kanálu',
    ],
];
