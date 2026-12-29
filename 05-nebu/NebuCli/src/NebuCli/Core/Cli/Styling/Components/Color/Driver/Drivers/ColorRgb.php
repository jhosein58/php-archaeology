<?php

namespace NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers;

use NebuCli\Core\Cli\Styling\Components\Color\Driver\Interface\ColorDriverInterface;
use NebuCli\Support\Helpers\ColorHelper;

class ColorRgb implements ColorDriverInterface
{
    private function tempelate(array $rgb, bool $isBg = false): string
    {
        return "\033[" . 38 + ($isBg ? 10 : 0) . ";2;$rgb[0];$rgb[1];$rgb[2]m";
    }
    private function hasBg($bg): bool{
        return ColorHelper::isValidRgb($bg);
    }
    private function makeBgTemplate(array $rgb, array $bg): string{
        return $this->tempelate($rgb) . $this->tempelate($bg, true);
    }
    private function makeRgb(array $rgb, array|bool $bg = false): string{
        if ($this->hasBg($bg)){
            return $this->makeBgTemplate($rgb, $bg);
        }
        return $this->tempelate($rgb, $bg);
    }

    public function rgb(array $rgb, array|bool $bg = false): string
    {
        return $this->makeRgb($rgb, $bg);
    }

}