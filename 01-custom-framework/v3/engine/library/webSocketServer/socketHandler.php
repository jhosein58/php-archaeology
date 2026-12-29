<?php

// out of cycle
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

include_once '../controller/socketController.php';
class App implements MessageComponentInterface {
    protected $controller;

    public function __construct() {
        $this->controller = new socketController();
        $this->controller->clients = new \SplObjectStorage;
        $this->controller->serverStart();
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