<?php
require __DIR__ . "/Helpers/functions.php";
require __DIR__ . "/Compiler/doCompile.php";


switch ($argv[1]) {
    case 'build':
        $t1 = microtime(true);
        build();
        $t2 = microtime(true);
        echo "\e[32mBuild completed in \e[33m" . round(($t2 - $t1) * 1000, 2) ."\e[32m ms\n\e[0m";
        break;
    case 'start':
        exec("php -S localhost:80");
        break;
}
