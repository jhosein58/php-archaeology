<?php

namespace NebuCli\Core\Cli\Styling\Factories;

use NebuCli\Core\Cli\Styling\Components\Format\Format;

class FormatFactory
{
    public function make(string $format): Format
    {
        return new Format(explode("|", $format));
    }
}