<?php

use Lava\App\Controllers\socketControllers\ttttttt;
use Lava\library\webSocketServer\socketHelper;
use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;

function color($color)
{
    switch ($color) {
        case 'red':
            echo "\e[31m";
            break;
        case 'white':
            echo "\e[0m";
            break;
        case 'green':
            echo "\e[32m";
            break;
        case 'blue':
            echo "\e[34m";
            break;
        case 'yellow':
            echo "\e[33m";
            break;
    }
}

function startServer()
{
    shell_exec('php -S localhost:80 -t ../');

}
$httpControllerTmp =  "<" . "?php" . "

namespace Lava\App\Controllers\httpControllers;

class ???putControllerNameHere???
{
    public static function main(): int | string
    {
        return 0;
    }
}";
$socketControllerTmp =  "<" . "?php" . '

namespace Lava\App\Controllers\socketControllers;
use Lava\library\webSocketServer\socketHelper;

class ???putControllerNameHere??? extends socketHelper
{
    public function onOpen($conn): void
    {
    }
    public function onMessage($from, $msg): void
    {
    }
    public function onClose($conn): void
    {
    }
}';
$socketHandlerTmp =  "<" . "?php" . '
namespace Lava\library\webSocketServer\Handlers;

use Lava\App\Controllers\socketControllers\???putControllerNameHere???;

use Ratchet\ConnectionInterface;
use Ratchet\MessageComponentInterface;


class ???putFullClassNameHere??? implements MessageComponentInterface {
    protected $controller;

    public function __construct() {
        $this->controller = new ???putControllerNameHere???();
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
}';

if ($argv[0] == 'lava') {
    switch ($argv[1]) {
        case 'start':
            color('green');
            echo  "Server started at: ";
            color('blue');
            echo 'http:// localhost:80' . PHP_EOL;
            color('white');

            startServer();
            break;
        case 'new-httpController':
            $httpControllerTmp = str_replace('???putControllerNameHere???', $argv[2], $httpControllerTmp);
            $controllerPath = 'App/Controllers/httpControllers/' . $argv[2] . '.php';
            fwrite(fopen($controllerPath, 'w'), $httpControllerTmp);
            color('green');
            echo  "Successfully created http controller at: ";
            color('blue');
            echo 'engine/' . $controllerPath . PHP_EOL;
            color('white');
            break;
        case 'new-socketController':
            $socketControllerTmp = str_replace('???putControllerNameHere???', $argv[2], $socketControllerTmp);
            $controllerPath = 'App/Controllers/socketControllers/' . $argv[2] . '.php';
            fwrite(fopen($controllerPath, 'w'), $socketControllerTmp);

            $handlerClassName = $argv[2] . '_Handler';
            $socketHandlerTmp = str_replace('???putControllerNameHere???', $argv[2], $socketHandlerTmp);
            $socketHandlerTmp = str_replace('???putFullClassNameHere???', $handlerClassName, $socketHandlerTmp);

            $handlerPath = 'library/webSocketServer/Handlers/' . $handlerClassName . '.php';
            fwrite(fopen($handlerPath, 'w'), $socketHandlerTmp);

            color('green');
            echo  "Successfully created socket controller at: ";
            color('blue');
            echo 'engine/' . $controllerPath . PHP_EOL;
            color('white');
            break;
        case 'socketServer':
            require_once 'library/webSocketServer/webSocketServer.php';
            break;
        default:
            color('red');
            echo 'not found: ';
            color('yellow');
            echo $argv[1] . PHP_EOL;
            color('white');
            break;
    }
}