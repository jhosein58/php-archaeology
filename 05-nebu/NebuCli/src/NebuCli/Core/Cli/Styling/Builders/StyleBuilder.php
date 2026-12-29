<?php

namespace NebuCli\Core\Cli\Styling\Builders;

use NebuCli\Core\Cli\Styling\Composites\StyleComposite;
use NebuCli\Support\Facades\Color;
use NebuCli\Support\Facades\Format;

class StyleBuilder
{
    protected ?StyleComposite $combiner = null;
    protected function getCombiner(): styleComposite{
        if(is_null($this->combiner)){
            $this->combiner = new styleComposite;
        }
        return $this->combiner;
    }
    public function color(string|array $rgb, string|array|bool $bg = false): StyleBuilder
    {
        $this->getCombiner()->add(Color::make($rgb, $bg));
        return $this;
    }
    public function format(string $formats): StyleBuilder{
        $this->getCombiner()->add(Format::make($formats));
        return $this;
    }
    public function get(): string{
        return $this->getCombiner()->get();
    }
}