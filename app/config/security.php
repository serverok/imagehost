<?php

return array(

    /*
    | Reverse proxies (IP or CIDR) whose client IP headers can be trusted.
    | Leave empty unless the site is behind a proxy AND the web server does
    | not already restore the visitor IP. Anyone can fake these headers when
    | the request does not come from your own proxy.
    */
    'trusted_proxies' => array(),

    // Failed logins allowed per IP address and per account in the time window.
    'login_attempts' => 10,
    'login_window_minutes' => 15,

    // Password reset and activation links stop working after this time.
    'token_lifetime_minutes' => 1440,

    // Upload limits.
    'max_upload_bytes' => 3145728,
    'max_image_pixels' => 25000000,
);
