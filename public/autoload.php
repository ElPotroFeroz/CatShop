<?php

function controllers_autoload($classname) {
    $paths = [
        '/var/www/html/src/controllers/' . $classname . '.php',
        '/var/www/html/src/models/' . $classname . '.php',
        '/var/www/html/src/config/' . $classname . '.php'
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            include $file;
            return;
        }
    }
}

spl_autoload_register('controllers_autoload');