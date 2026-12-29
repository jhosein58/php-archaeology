<?php

// out of cycle
require '../vendor/autoload.php';
require '../library/webSocketServer/socketHelper.php';
require '../library/webSocketServer/socketHandler.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new App()
        )
    ),
    9000
);

$server->run();
