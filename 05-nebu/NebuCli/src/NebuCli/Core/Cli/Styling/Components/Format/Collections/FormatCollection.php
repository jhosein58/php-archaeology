<?php

namespace NebuCli\Core\Cli\Styling\Components\Format\Collections;

class FormatCollection
{
    public array $formats = [
        'bold' => "\e[1m",
        'dim' => "\e[2m",
        'italic' => "\e[3m",
        'underline' => "\e[4m",
        'blink' => "\e[5m",
        'reversed' => "\e[7m",
        'hidden' => "\e[8m",
        'reset' => "\e[0m",
    ];
}