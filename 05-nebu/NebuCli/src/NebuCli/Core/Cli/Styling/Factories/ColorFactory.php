<?php

namespace NebuCli\Core\Cli\Styling\Factories;

use NebuCli\Core\Cli\Styling\Components\Color\Color;
use NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers\ColorRgb;
use NebuCli\Core\Cli\Styling\Components\Color\Driver\Interface\ColorDriverInterface;
use NebuCli\Support\Helpers\ColorHelper;

class ColorFactory implements ColorDriverInterface
{
    private ColorDriverInterface $driver;
    public function __construct(ColorDriverInterface $driver){
        $this->driver = $driver;
    }
    public function make(string|array $rgb, string|array|bool $bg = false): ?Color{
        if($this->driver instanceof ColorRgb){

            $rgb = ColorHelper::toRgb($rgb);
            if (!is_bool($bg)){
                $bg = ColorHelper::toRgb($bg);
            }
            return new Color($this->driver->rgb($rgb, $bg), $rgb);

        }
        return null;
    }

}