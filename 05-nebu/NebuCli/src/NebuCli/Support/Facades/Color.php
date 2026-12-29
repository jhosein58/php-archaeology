<?php

namespace NebuCli\Support\Facades;

use NebuCli\Core\Cli\Styling\Components\Color\Driver\ColorDriver;
use NebuCli\Core\Cli\Styling\Factories\ColorFactory;
use NebuCli\Core\Config\Config;

class Color
{
    private static ?ColorFactory $factory = null;
    public static function getFactory(): ColorFactory
    {
        if (is_null(self::$factory)) {
            $driverName = Config::get('colorMode');
            $colorDriver = new ColorDriver::$drivers[$driverName];
            self::$factory = new ColorFactory($colorDriver);
        }
        return self::$factory;
    }
    public static function make(string|array $rgb, string|array|bool $bg = false): \NebuCli\Core\Cli\Styling\Components\Color\Color{
        return self::getFactory()->make($rgb, $bg);
    }
}