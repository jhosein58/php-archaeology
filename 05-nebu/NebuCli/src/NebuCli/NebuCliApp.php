<?php

namespace NebuCli;

use NebuCli\Core\Config\Config;
use NebuCli\Support\Facades\CLI;
use NebuCli\Support\Facades\Color;
use NebuCli\Core\Cli\Styling\Factories\ColorFactory;

class NebuCliApp
{
    public ColorFactory $color;
    public CLI $cli;
    public function __construct(array $config = [])
    {
        Config::update($config);

        $this->color = Color::getFactory();

        $this->cli = new CLI();
    }
}