<?php

namespace NebuCli\Support\Facades;

use NebuCli\Core\Cli\Output\CliOutputHandler;
use NebuCli\Core\Cli\Styling\Builders\StyleBuilder;

class CLI
{
    private $output;
    public function __construct(){
        $this->output = new CliOutputHandler;
    }
    public function print(string $message = '', StyleBuilder|int $color = 1, int $newLine = 1): void
    {
        $this->output->print($message, $color, $newLine);
    }
    public function clear(): void{
        $this->output->clear();
    }
}