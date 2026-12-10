<?php

declare(strict_types=1);

return [
    'title' => 'Balkonová stanice · Stínová reference',
    'kicker' => 'Korekce krytu · kontrola proti referenci',
    'heading' => 'Porovnání se stínovou referencí',
    'date_group' => 'Datum porovnání',
    'previous_day' => 'Předchozí den',
    'date' => 'Datum',
    'next_day' => 'Následující den',
    'intro' => 'Stínová reference minus vypočtená teplota ve stínu za jeden kalendářní den místního času, pro srovnání i se stanicí ČHMÚ Plzeň-Mikulka. Vyberte datum až 30 dní zpátky.',
    'how_it_works' => 'Jak stínová reference funguje',
    'strip' => 'Stínová reference proti odhadu ve stínu',
    'legend_reference' => 'Stínová reference − odhad ve stínu',
    'legend_mikulka' => 'Mikulka − odhad ve stínu, čárkovaně',
    'no_day_matches' => 'Pro tento den zatím nejsou spárovaná měření.',
    'day_note' => 'Desetiminutové intervaly v místním čase (Europe/Prague). Kladná hodnota znamená, že referenční teplota je vyšší než odhad. Obě křivky se mohou lišit jen v době, kdy na kryt ráno svítí slunce, a v první hodině poté. Pro tento časový úsek se stínová reference zobrazí až poté, co je kryt opět hodinu ve stínu. Pokud chybí některá ze dvou kotev, stínová reference se pro tento úsek nezobrazí. Mezera znamená chybějící data nebo nedostupnou korekci. Data ČHMÚ mohou dorazit později. Dny se změnou času mají 23 nebo 25 hodin.',
    'improvement_strip' => 'Zlepšení znovu natrénovaného modelu',
    'improvement_legend' => 'Zlepšení modelu #:id · :status oproti používanému modelu',
    'improvement_note' => '|stínová reference − používaný model| − |stínová reference − model #:id| ve stejných desetiminutových intervalech. Kladná hodnota znamená, že znovu natrénovaný model je stínové referenci blíž. Záporná hodnota znamená, že je od ní dál. Graf zobrazuje jen dny, kdy se model ověřuje.',

    'candidate' => [
        'kicker' => 'Model ve validaci',
        'heading' => 'Kalibrace #:id',
        'schedule' => 'Trénováno :trained_from - :trained_until, validace na nových měřeních :validating_from - :validating_until. Rozhodne se po :decided. Používaný model nahradí jen tehdy, když proti stínové referenci nevyjde hůř.',
    ],

    'deviation' => [
        'kicker' => 'Posledních 30 dní · nezávisle na zvoleném datu',
        'heading' => 'Odchylka od stínové reference',
        'count' => 'Spárovaných měření: :count. Oba sloupce vycházejí ze stejných měření, nejvýš 90 sekund od použitelné reference a až po validaci kalibrace.',
        'shield_sensor' => 'Senzor v krytu',
        'shade_estimate' => 'Odhad ve stínu',
        'no_matches' => 'Zatím žádná spárovaná korigovaná měření. Je potřeba ověřená kalibrace, měření světla a referenční data.',
        'unavailable' => 'Vyřazené shody s referencí, protože korekce nebyla k dispozici: :count.',
        'note' => 'Rozdíl získáme odečtením stínové reference od teploty na balkonu. Kladná hodnota znamená, že na balkonu vychází vyšší teplota. Místní odchylku zohledňujeme od chvíle, kdy na kryt ráno začne svítit slunce, až do hodiny po jeho zastínění. Po zbytek dne slouží jako reference přímo teplota z Mikulky, takže se do výsledku promítají i místní rozdíly v počasí. Pokud chybí některá ze dvou kotev, měření z tohoto ranního úseku se vynechají. Historické odhady používají jen kalibrace, které byly v době měření už ověřené.',
        'difference' => 'Rozdíl, °C',
        'rows' => [
            'mae' => 'Průměrná absolutní odchylka',
            'bias' => 'Průměrný rozdíl se znaménkem',
            'min' => 'Nejmenší rozdíl se znaménkem',
            'max' => 'Největší rozdíl se znaménkem',
        ],
    ],

    'history' => [
        'kicker' => 'Všechny kalibrace · nezávisle na zvoleném datu',
        'heading' => 'Historie modelů',
        'empty' => 'Zatím žádné kalibrace.',
        'none_in_use' => 'Odhad teploty ve stínu není k dispozici, protože se momentálně nepoužívá žádný model.',
        'note' => 'Průměrnou absolutní odchylku (MAE) obou modelů porovnáváme za dny, kdy se novější model ověřoval, a jen u měření, pro která mají odhad oba. Používáme stejnou referenci jako při ověřování modelu. Zpočátku to byla samotná Mikulka, později stínová reference. Zlepšení spočítáme tak, že od MAE předchozího modelu odečteme MAE novějšího modelu. Kladná hodnota znamená, že je novější model blíž referenci. U modelu, který se stále ověřuje, tabulka zahrnuje dosavadní dny ověřování. Pomlčka ve sloupci s MAE předchozího modelu znamená, že se žádný nepoužíval. MAE novějšího modelu pak vychází ze všech měření použitých k jeho ověření. Zvýrazněný řádek označuje právě používaný model.',
        'columns' => [
            'model' => 'Model',
            'status' => 'Stav',
            'trained' => 'Trénováno',
            'validated' => 'Validováno',
            'observations' => 'Měření',
            'judged_against' => 'Hodnoceno proti',
            'previous_mae' => 'MAE předchozího modelu, °C',
            'own_mae' => 'MAE tohoto modelu, °C',
            'improvement' => 'Zlepšení, °C',
            'sun_improvement' => 'Zlepšení na slunci, °C',
            'in_use' => 'Používán',
        ],
        'statuses' => [
            'in_use' => 'používá se',
            'accepted' => 'přijat',
            'validating' => 've validaci',
            'rejected' => 'zamítnut',
        ],
        'now' => 'dosud',
        'references' => [
            'shade' => 'Stínová reference',
            'mikulka' => 'Mikulka',
        ],
    ],

    'shade_reference' => [
        'kicker' => 'Proti čemu se korekce hodnotí',
        'heading' => 'Stínová reference',
        'distance' => 'Stanice ČHMÚ Plzeň-Mikulka je asi 3,5 km daleko. I když na kryt nesvítí slunce, liší se balkon a Mikulka běžné ráno zhruba o půl stupně. Samotná Mikulka proto nerozezná lepší korekci od místního rozdílu mezi oběma místy.',
        'offset' => 'Kryt je ve stínu, než na něj dopadne slunce, a pak znovu půl hodiny poté, co z něj slunce zmizí. V těch chvílích senzor měří vzduch na balkonu a jeho rozdíl od Mikulky je místní odchylka. Stínová reference je Mikulka plus tato odchylka:',
        'first_anchor' => 'První kotva je průměrná odchylka v hodině před tím, než slunce dopadne na kryt, z měření pod :lux lx.',
        'second_anchor' => 'Druhá kotva je průměrná odchylka 30 až 60 minut poté, co slunce z krytu zmizí.',
        'line' => 'Od chvíle, kdy slunce dopadne na kryt, do hodiny po jeho odchodu z krytu vyprchává naakumulované teplo. Po tu dobu vede odchylka po přímce od první kotvy ke druhé. Průběh rána přitom dál určuje Mikulka.',
        'outside' => 'Mimo toto okno je stínovou referencí samotná Mikulka.',
        'no_anchors' => 'Den bez obou kotev nemá v tomto okně stínovou referenci. Jeho měření z tohoto okna se do kalibrace ani validace nezapočítávají.',
        'fitting' => 'Korekci ladíme podle stínové reference. Znovu natrénovaný model nahradí ten používaný, pokud při porovnání s touto referencí dopadne stejně dobře nebo lépe. Za zatažených rán od 1. října do 5. listopadu 2026, kdy se kryt neohřívá a očekávaný rozdíl je nulový, činila průměrná odchylka od nuly 0,21 °C u stínové reference a 0,52 °C u Mikulky.',
        'assumption' => 'Přímka je předpoklad: během slunečného rána se místní odchylka může měnit nerovnoměrně a test za zataženého počasí to ověřit nedokáže. Shoda se stínovou referencí dokládá lepší korekci krytu. Není to ale měření chyby, která na balkonu zbývá.',
    ],
];
