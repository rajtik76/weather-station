<?php

declare(strict_types=1);

return [
    'title' => 'Balkonová stanice · Grafy',
    'heading' => 'Grafy',
    'intro' => 'Měření senzorů a vypočtená teplota ve stínu na jedné společné časové ose. Tažením přes graf ho přiblížíte, v liště nad grafy můžete okno posouvat po celém záznamu.',
    'range' => 'Rozsah',
    'records' => '{1} záznam|[2,4] záznamy|[0,*] záznamů',
    'reset_zoom' => 'Zrušit přiblížení',

    'strips' => [
        'channels' => 'Kanály',
        'whole_record' => 'Celý záznam',
        'navigator' => 'Přehled celého záznamu s vyznačeným aktuálním výřezem. Tažením výřezu se posunete v čase. Tažením jeho okrajů změníte rozsah.',
        'empty' => 'V tomto rozsahu nic není',
        'empty_note' => 'Mezi :from a :to stanice nic nenaměřila. Zvolte širší rozsah nebo zrušte přiblížení.',
        'temperature_humidity' => 'Teplota a vlhkost',
        'dew_point' => 'Rosný bod',
        'shade_estimate' => 'Odhad ve stínu',
        'shade_note' => 'Odhad ve stínu používá korekci krytu. Mezera znamená, že odhad nebyl k dispozici.',
        'noise' => 'Hluk',
        'noise_band' => 'LA90 až LA10',
        'spectrum' => 'Spektrum hluku',
        'spectrum_range' => 'Třetinooktávové spektrum, 25 Hz až 8 kHz',
        'spectrum_marks' => 'Déšť je vyznačený nahoře a vítr dole. Silný déšť i silný vítr mají výraznější značky.',
        'light_in_shield' => 'Světlo v krytu',
        'light_scale' => 'Měřítko světla',
        'light_scales' => [
            'log' => 'Log',
            'linear' => 'Lineární',
        ],
    ],

    'station' => [
        'heading' => 'Stanice',
        'transmissions' => 'Poslední přenosy',
        'last_windows' => '{1} Poslední :count okno · kdy dorazilo|[2,4] Poslední :count okna · kdy dorazila|[0,*] Posledních :count oken · kdy dorazila',
        'report' => 'Hlášení stanice',
        'report_at' => 'Hlášení · :at',
        'rows' => [
            'firmware' => 'firmware',
            'board' => 'deska',
            'uptime' => 'doba běhu',
            'last_reset' => 'poslední reset',
            'network' => 'síť',
            'rssi' => 'RSSI',
            'heap_free' => 'volná halda',
            'heap_lowest' => 'nejnižší volná halda',
            'buffered' => 'čeká na odeslání',
            'failed_uploads' => 'neúspěšná odeslání',
            'network_switches' => 'přepnutí sítě',
            'clock_drift' => 'odchylka hodin',
            'clock_drift_worst' => 'nejhorší odchylka hodin',
            'clock_synced' => 'hodiny seřízeny',
        ],
        'windows' => '{1} :count okno|[2,4] :count okna|[0,*] :count oken',
        'in_a_row' => ':count za sebou',
        'networks' => [
            'primary' => 'hlavní',
            'backup' => 'záložní',
        ],
        'drift_over' => ':drift za :duration',
    ],
];
