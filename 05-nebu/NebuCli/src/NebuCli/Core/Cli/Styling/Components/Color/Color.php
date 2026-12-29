<?php

namespace NebuCli\Core\Cli\Styling\Components\Color;

use NebuCli\Core\Config\Config;
use NebuCli\Core\Cli\Styling\Interface\StyleComponentInterface;
class Color implements StyleComponentInterface
{
    private string $type;
    private string $colorAnsi;
    private array $rgb;
    private array $gradients = [];
    private int $gradientDegrees;
    private string $resetColor;

    public function __construct(string $colorAnsi, array $rgb){
        $this->colorAnsi = $colorAnsi;
        $this->rgb = $rgb;
        $this->resetColor = Config::get('resetColor');
    }
    public function get(): string{
        return $this->colorAnsi;
    }
    public function reset(): string{
        return $this->resetColor;
    }
}