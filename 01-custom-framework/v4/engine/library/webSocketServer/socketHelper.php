<?php

namespace Lava\library\webSocketServer;
class socketHelper
{
    public $clients;

    public function newConnection($conn): void
    {
        $this->clients->attach($conn);
    }
    public function closeConnection($conn): void
    {
        $this->clients->detach($conn);
    }
    public function broadcast($from, $msg): void
    {
        foreach ($this->clients as $client) {
            if ($from !== $client) {
                $client->send($msg);
            }
        }
    }
}