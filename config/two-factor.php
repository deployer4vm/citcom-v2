<?php

return [
    'required' => false,
    'issuer' => env('TWO_FACTOR_ISSUER', 'CITCOM'),
    'challenge_seconds' => 300,
];
