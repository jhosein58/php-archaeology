<?php

namespace NebuCli\Support\Helpers;

use NebuCli\Core\Config\Config;

class ColorHelper
{
    public static function rgbRange($code)
    {
        return max(0, min($code, 255));
    }

    public static function inRgbRange(int $colorNumber): bool
    {
        return 0 <= $colorNumber and 255 >= $colorNumber;
    }

    public static function hasThreeColors(mixed $rgb): bool
    {
        return  is_array($rgb) and (count($rgb) === 3);
    }

    public static function checkRgbIndexes(array $rgb): bool
    {
        foreach ($rgb as $c) {
            if (!is_int($c) || !self::inRgbRange($c)) {
                return false;
            }
        }
        return true;
    }

    public static function isValidRgb(mixed $rgb): bool
    {
        if (!self::hasThreeColors($rgb) or !self::checkRgbIndexes($rgb)) {
            return false;
        }
        return true;
    }

    public static function hexToRgb(string $hex): array
    {
        $hex = str_replace('#', '', $hex);

        if (strlen($hex) == 3) {
            $hex = str_repeat($hex[0], 2) . str_repeat($hex[1], 2) . str_repeat($hex[2], 2);
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return array($r, $g, $b);
    }

    public static function toRgb(array|string $color)
    {
        if (is_array($color)) {
            return self::rgbCalibration($color);
        }
        return self::hexToRgb($color);
    }

    public static function rgbCalibration(array $rgb): array
    {
        $res = [];
        foreach ($rgb as $c) {
            $res[] = self::rgbRange($c);
        }
        return [$res[0] ?? 0, $res[1] ?? 0, $res[2] ?? 0];
    }
    public static function reset(): string{
        return Config::get('resetStyles');
    }
}