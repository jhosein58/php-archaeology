<?php

namespace NebuCli\Core\Cli\Styling\Components\Color\Driver;

class ColorDriver
{
    public static array $drivers = [
        'ansi' => \NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers\ColorAnsi::class,
        'c256' => \NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers\Color256::class,
        'rgb' => \NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers\ColorRgb::class,
        ];
}