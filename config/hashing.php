<?php

return [
    // Accounts without a normal password hash must get 'wrong password', not an error page.
    'bcrypt' => [
        'rounds' => 12,
        'verify' => false,
    ],
];
