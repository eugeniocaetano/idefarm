<?php

return [
    'platform_fee_percent' => env('PLATFORM_FEE_PERCENT', 10),
    'platform_fee_min' => env('PLATFORM_FEE_MIN', 0),
    'mozambique_bounds' => [
        'min_lat' => -26.9,
        'max_lat' => -10.5,
        'min_lng' => 30.2,
        'max_lng' => 41.9,
    ],
];
