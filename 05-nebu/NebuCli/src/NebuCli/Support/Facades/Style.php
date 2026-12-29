<?php

namespace NebuCli\Support\Facades;

use NebuCli\Core\Cli\Styling\Builders\StyleBuilder;

class Style
{
    public static function color($rgb, $bg = false): StyleBuilder{
        return (new StyleBuilder())->color($rgb, $bg);
    }
    public static function format($formats): StyleBuilder{
        return (new StyleBuilder())->format($formats);
    }
    public static function empty(): StyleBuilder{
        return new StyleBuilder();
    }
}