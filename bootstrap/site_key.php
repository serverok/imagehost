<?php

/*
| Encryption key, created on first use so that every site has its own.
| It is kept in a PHP file, so opening it in a browser shows nothing.
*/

return (function () {
    $file = dirname(__DIR__) . '/storage/meta/app_key.php';

    // On the command line the file could get an owner the web server cannot read.
    if (PHP_SAPI === 'cli' && ! is_readable($file)) {
        return null;
    }

    if (! is_file($file)) {
        // Write to a temporary file and link it, so two first visits agree on one key.
        $temp = $file . '.' . getmypid() . '.php';

        if (@file_put_contents($temp, "<?php\n\nreturn '" . bin2hex(random_bytes(16)) . "';\n") === false) {
            throw new RuntimeException('Folder storage/meta must be writable by the web server.');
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
        throw new RuntimeException('Invalid encryption key in storage/meta/app_key.php.');
    }

    return $key;
})();
