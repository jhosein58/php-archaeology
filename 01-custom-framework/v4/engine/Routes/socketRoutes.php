<?php

use Lava\Core\Route;

Route::socketServer('localhost:9000', [
    '/' => 'mainSocketController',
]);