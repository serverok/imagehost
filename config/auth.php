<?php

return [
    'defaults' => ['guard' => 'web'],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],
];
