<?php

namespace NebuCli\Core\Cli\Styling\Composites;

use NebuCli\Core\Cli\Styling\Interface\StyleComponentInterface;

class StyleComposite implements StyleComponentInterface
{
    protected array $components = [];
    public function add(StyleComponentInterface $component): void{
        $this->components[] = $component;
    }
    public function get(): string{
        $result = "";
        foreach($this->components as $component){
            $result .= $component->get();
        }
        return $result;
    }
}