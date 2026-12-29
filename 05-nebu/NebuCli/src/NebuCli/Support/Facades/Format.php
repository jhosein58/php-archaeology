<?php

namespace NebuCli\Support\Facades;

use NebuCli\Core\Cli\Styling\Factories\FormatFactory;

class Format
{
    private static ?FormatFactory $factory = null;
    public static function getFactory(): FormatFactory{
        if(is_null(self::$factory)){
            self::$factory = new FormatFactory;
        }
        return self::$factory;
    }
    public static function make(string $formats): \NebuCli\Core\Cli\Styling\Components\Format\Format{
        return self::getFactory()->make($formats);
    }
}