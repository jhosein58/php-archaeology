<?php

namespace NebuWave\Core;
use NebuWave\Core\Config\ApplicationConfig;

class Application
{
    private static ?Application $app = null;
    private array $configs = [];
    private static function hasApplication(): bool{
        return !is_null(self::$app);
    }
    private static function getApplication(array $configs = []): Application{
        if (!self::hasApplication()) {
            self::$app = new self($configs);
        }
        return self::$app;
    }
    public static function launch(float $bpm = 130, array $configs = []): Application{

        ApplicationConfig::$bpm = $bpm;

        $app = self::getApplication($configs);
        return $app;
    }
    private function __construct(array $configs = []){
        $this->configs = $configs;
    }
}