<?php

namespace NebuCli\Core\Cli\Styling\Components\Color\Driver\Drivers;
use NebuCli\Core\Cli\Styling\Components\Color\Driver\Interface\ColorDriverInterface;

class ColorAnsi implements ColorDriverInterface
{
    private function tempelate(int $code, bool $isBg = false): string{
        return "\033[" . $code + ($isBg ? 10 : 0) . "m";
    }
    public function black(bool $isBg = false): string
    {
        return $this->tempelate(30, $isBg);
    }
    public function red(bool $isBg = false): string
    {
        return $this->tempelate(31, $isBg);
    }
    public function green(bool $isBg = false): string
    {
        return $this->tempelate(32, $isBg);
    }
    public function yellow(bool $isBg = false): string
    {
        return $this->tempelate(33, $isBg);
    }
    public function blue(bool $isBg = false): string
    {
        return $this->tempelate(34, $isBg);
    }
    public function magenta(bool $isBg = false): string
    {
        return $this->tempelate(35, $isBg);
    }
    public function cyan(bool $isBg = false): string
    {
        return $this->tempelate(36, $isBg);
    }
    public function white(bool $isBg = false): string
    {
        return $this->tempelate(37, $isBg);
    }

}