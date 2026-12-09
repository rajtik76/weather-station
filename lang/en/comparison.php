<?php

declare(strict_types=1);

return [
    'title' => 'Balcony Station · Shade reference',
    'kicker' => 'Shield correction · reference check',
    'heading' => 'Against the shade reference',
    'date_group' => 'Comparison date',
    'previous_day' => 'Previous day',
    'date' => 'Date',
    'next_day' => 'Next day',
    'intro' => 'The shade reference minus the calculated shade temperature on one local calendar day, with ČHMÚ Plzeň-Mikulka alongside. Choose a date up to 30 days back.',
    'how_it_works' => 'How the shade reference works',
    'strip' => 'Shade reference vs shade estimate',
    'legend_reference' => 'Shade reference − shade estimate',
    'legend_mikulka' => 'Mikulka − shade estimate, dashed',
    'no_day_matches' => 'No matched observations for this day yet.',
    'day_note' => 'Ten-minute slots, Europe/Prague. Positive means the reference is warmer. Outside the morning sun on the shield and the hour after it, both lines are the same. Inside that window the shade reference appears only once the shield has been in shade again for an hour, and not at all on a day without both anchors. Gaps mean missing data or an unavailable correction. ČHMÚ observations can arrive later. Days when the clocks change contain 23 or 25 hours.',
    'improvement_strip' => 'Retrained model improvement',
    'improvement_legend' => 'Improvement of model #:id · :status over the model in use',
    'improvement_note' => "|shade reference − model in use| − |shade reference − model #:id| in the same ten-minute slots. Positive means the retrained model is closer to the shade reference, negative that it is further away. Drawn only on the model's own validation days.",

    'candidate' => [
        'kicker' => 'Model under validation',
        'heading' => 'Calibration #:id',
        'schedule' => 'Trained :trained_from - :trained_until, validating on new readings :validating_from - :validating_until. Decided after :decided; it replaces the model in use only if it is not worse against the shade reference.',
    ],

    'deviation' => [
        'kicker' => 'Last 30 days · independent of selected date',
        'heading' => 'Deviation from the shade reference',
        'count' => ':count matched observations. Both columns use the same observations, within 90 seconds of a usable reference, after calibration validation.',
        'shield_sensor' => 'Shield sensor',
        'shade_estimate' => 'Shade estimate',
        'no_matches' => 'No matched corrected observations yet. A validated calibration, light measurements and reference data are needed.',
        'unavailable' => ':count reference matches excluded because the correction was unavailable.',
        'note' => 'Signed differences are station minus the shade reference; positive means warmer. Outside the morning sun and the hour after it the reference is Mikulka itself, so local weather differences between the two places are included there. Readings inside that window on a day without both anchors are left out. Historical estimates use only calibrations already validated at the time of measurement.',
        'difference' => 'Difference, °C',
        'rows' => [
            'mae' => 'Mean absolute deviation',
            'bias' => 'Mean signed difference',
            'min' => 'Minimum signed difference',
            'max' => 'Maximum signed difference',
        ],
    ],

    'history' => [
        'kicker' => 'All calibrations · independent of selected date',
        'heading' => 'Model history',
        'empty' => 'No calibrations yet.',
        'none_in_use' => 'No model corrects the page now; the shade estimate is unavailable.',
        'note' => "Mean absolute deviation on each model's validation days, against the model that was in use before it, on the observations where both have an estimate. The reference is the one the model was judged against when it was validated: Mikulka itself until the shade reference arrived, the shade reference since. Improvement is the previous model's MAE minus this model's; positive means this model is closer to that reference. A model under validation shows its days so far. A dash under the previous model means none was in use; this model's MAE then covers all its validation observations. The highlighted row corrects the page now.",
        'columns' => [
            'model' => 'Model',
            'status' => 'Status',
            'trained' => 'Trained',
            'validated' => 'Validated',
            'observations' => 'Observations',
            'judged_against' => 'Judged against',
            'previous_mae' => 'Previous model MAE, °C',
            'own_mae' => 'This model MAE, °C',
            'improvement' => 'Improvement, °C',
            'sun_improvement' => 'Sun-facing improvement, °C',
            'in_use' => 'In use',
        ],
        'statuses' => [
            'in_use' => 'in use',
            'accepted' => 'accepted',
            'validating' => 'validating',
            'rejected' => 'rejected',
        ],
        'now' => 'now',
        'references' => [
            'shade' => 'Shade reference',
            'mikulka' => 'Mikulka',
        ],
    ],

    'shade_reference' => [
        'kicker' => 'What the correction is judged against',
        'heading' => 'The shade reference',
        'distance' => 'ČHMÚ Plzeň-Mikulka is about 3.5 km away. Even with no sun on the shield, the balcony and Mikulka differ by about half a degree on a typical morning, so Mikulka alone cannot tell a better correction from a local difference between the two places.',
        'offset' => "The shield is in shade before the sun reaches it and again half an hour after the sun has left. At those times the sensor reads the balcony's air, and its difference from Mikulka is the local offset. The shade reference is Mikulka plus that offset:",
        'first_anchor' => 'The first anchor is the mean offset in the hour before the sun reaches the shield, from readings below :lux lx.',
        'second_anchor' => 'The second anchor is the mean offset 30 to 60 minutes after the sun has left the shield.',
        'line' => "From the moment the sun reaches the shield until an hour after it leaves, while the shield's stored heat fades, the offset runs in a straight line from the first anchor to the second. Mikulka still sets the shape of the morning.",
        'outside' => 'Outside that window the shade reference is Mikulka itself.',
        'no_anchors' => 'A day without both anchors has no shade reference in that window. Its readings there are left out of calibration and validation.',
        'fitting' => 'The correction is fitted to the shade reference, and a retrained model replaces the one in use only if it is not worse against it. On overcast mornings between 1 October and 5 November 2026, when the shield gains no heat and the right difference is zero, the shade reference was 0,21 °C from zero on average and Mikulka 0,52 °C.',
        'assumption' => 'The straight line is an assumption: the local offset can change unevenly through a sunny morning, and the overcast test cannot check that. Agreement with the shade reference is evidence of a better shield correction, not a measurement of the remaining error on the balcony.',
    ],
];
