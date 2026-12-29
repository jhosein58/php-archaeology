<?php

namespace NebuCli\Core\Cli\Output;

use NebuCli\Core\Cli\Styling\Builders\StyleBuilder;
use NebuCli\Support\Facades\Style;
use NebuCli\Core\Cli\Styling\Components\Color\Color;
use NebuCli\Core\Config\Config;
use NebuCli\Support\Helpers\ColorHelper;

class CliOutputHandler
{
    private static function write(string $message): void{
        echo $message;
    }
    private static function writeln(string $message = '', int $newLine = 1): void{
        self::write($message . str_repeat(PHP_EOL, $newLine));
    }
    private static function addColor(string $message = '', ?Color $color = null): string{
        if (is_null($color)) {
            $color = new Color(Config::get('resetColor'), [0,0,0]);
        }
        return $color->get() . $message . ColorHelper::reset();
    }
    private static function addStyles(string $message = '', ?StyleBuilder $style = null): string{
        if (is_null($style)) {
            $style = Style::empty();
        }
        return $style->get() . $message . ColorHelper::reset();
    }
    public static function print(string $message = '', StyleBuilder|int $style = 1, int $newLine = 1): void{
        if (is_int($style)) {
            self::writeln($message, $style);
        }elseif ($style instanceof StyleBuilder) {
            self::writeln(self::addStyles($message, $style), $newLine);
        }
    }
    public static function clear(): void
    {
        self::print("\033[2J\033[;H", 0);
    }
}