<?php

namespace Lava\App\Controllers\socketControllers;
use Lava\library\webSocketServer\socketHelper;

class mainSocketController extends socketHelper
{
    public function onOpen($conn): void
    {
        $this->newConnection($conn);
    }
    public function onMessage($from, $msg): void
    {
        $this->broadcast($from, $msg);
    }
    public function onClose($conn): void
    {
        $this->closeConnection($conn);
    }
}
