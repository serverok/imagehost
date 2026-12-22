<?php

/*
| Encryption key, created on first use so that every site has its own.
| It is kept in a PHP file, so opening it in a browser shows nothing.
*/

return call_user_func(function() {
    $file = __DIR__ . '/storage/meta/app_key.php';

    if (! is_file($file)) {
        $strong = false;
        $key = bin2hex(openssl_random_pseudo_bytes(16, $strong));

        if (! $strong) {
            throw new RuntimeException('Unable to create a secure encryption key.');
        }

        // Write to a temporary file and link it, so two first visits agree on one key.
        $temp = $file . '.' . getmypid() . '.php';

        if (@file_put_contents($temp, "<?php\n\nreturn '" . $key . "';\n") === false) {
            throw new RuntimeException('Folder app/storage/meta must be writable by the web server.');
        }

        @chmod($temp, 0600);
        if (! @link($temp, $file) && ! is_file($file)) {
            @copy($temp, $file);
            @chmod($file, 0600);
        }
        @unlink($temp);
    }

    $key = require $file;

    if (! is_string($key) || strlen($key) !== 32) {
        throw new RuntimeException('Invalid encryption key in app/storage/meta/app_key.php.');
    }

    return $key;
});
