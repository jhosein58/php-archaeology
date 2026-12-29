<?php

namespace NebuCli\Core\Config;

class Config
{
    public static array $avilableConfigs = [
        'colorMode' => [
            'ansi',
            //'c256',
            'rgb'],
        'resetColor' => ["\033[0m"],
        'resetStyles' => ["\033[0m"]
    ];

    public static array $configs = [
        'colorMode' => 'rgb',
        'resetColor' => "\033[0m",
        'resetStyles' => "\033[0m"
    ];

    public static function update(array $config = []): void
    {
        foreach ($config as $k => $v) {
            if (!isset(self::$avilableConfigs[$k]) or !in_array($v, self::$avilableConfigs[$k])) {
                continue;
            }
            self::$configs[$k] = $v;
        }
    }
    public static function get(string $key,?string $default = null): ?string{
        return self::$configs[$key] ?? $default;
    }
}