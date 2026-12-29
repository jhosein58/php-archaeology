<?php

require __DIR__ . '/NebuLoader/forceLoad.php';


$app = new \NebuLoader\Application(
    include __DIR__ . '/../NebuLoader.php',
    dirname(__DIR__)
);

$app->registerAutoloader(
    $app->loader->classLoader()
);