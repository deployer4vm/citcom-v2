<?php

return [
    'required' => true,
    'issuer' => env('TWO_FACTOR_ISSUER', 'CITCOM'),
    'challenge_seconds' => 300,
];
