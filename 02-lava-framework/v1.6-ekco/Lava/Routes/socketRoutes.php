<?php

use Lava\Core\route;

route::socketServer('localhost:9000', [
    '/' => 'mainSocketController',
]);