<?php
namespace Lava\library\webSocketServer\Handlers;

use Lava\App\Controllers\socketControllers\mainSocketController;

use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;


class mainSocketController_Handler implements MessageComponentInterface {
    protected $controller;

    public function __construct() {
        $this->controller = new mainSocketController();
        $this->controller->clients = new \SplObjectStorage;
        echo "server started" . PHP_EOL;
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->controller->onOpen($conn);
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $this->controller->onMessage($from, $msg);
    }

    public function onClose(ConnectionInterface $conn) {
        $this->controller->onClose($conn);
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }
}