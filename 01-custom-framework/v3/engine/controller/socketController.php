<?php

// out of cycle
class socketController extends socketHelper
{
    public function serverStart(): void
    {
       echo 'server started' . PHP_EOL;
    }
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