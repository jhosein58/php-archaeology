<?php

// record start time
define('LAVA_START', microtime(true));

// location of framework
$LavaLocation = '../../Lava';  // <--- change this if you moved public content into another path

// load composer autoloader
require __DIR__ . '/' . $LavaLocation . '/vendor/autoload.php';

// start application
(new Lava\Core\Launcher())->start();
