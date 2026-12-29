<?php

namespace NebuLoader;

class StaticLoader
{
    private static array $loaded = [];
    private static array $prefixes;
    private static $bassPath;
    public function __construct( $bassPath)
    {
        self::$bassPath = $bassPath;
    }
    public static function isLoaded(string $name): bool{
        return isset(self::$loaded[$name]);
    }
    public static function load(string $dir): void
    {
        if (file_exists($dir) and !self::isLoaded($dir)) {
            self::$loaded[$dir] = require $dir;
        }
    }
    public function setPrefixes(Config $configs): void{
        self::$prefixes = $configs->getPrefixes();
    }
    public static function prefix(string $fullName): string{
        return explode('\\', $fullName)[0] . '\\';
    }
    public static function isAvailable(string $name): bool{
        return array_key_exists(self::prefix($name), self::$prefixes);
    }
    public static function getFullPath(string $path): string{
        return self::$bassPath . '/' . $path;
    }
    public static function classLoader(): callable{
        return function ($nameSpace) {
            if (self::isAvailable($nameSpace)) {

                $segments = explode('\\', $nameSpace);
                $segments[0] = trim(self::$prefixes[self::prefix($nameSpace)], '/');
                $path = implode('/', $segments) . '.php';

                self::load(self::getFullPath($path));
            }
        };
    }
}