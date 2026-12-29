<?php

namespace NebuWave\Core\AudioEngine\ValueSource;

use NebuWave\Core\AudioEngine\ValueSource\Envelope\Interface\ENVInterface;

class Val
{
    private ENVInterface|float $value;

    public function __construct(float|ENVInterface $value)
    {
        $this->value = $value;
    }

    public function reset(): void{
        if ($this->value instanceof ENVInterface) {
            $this->value->reset();
        }
    }
    public function get(): float{
        if ($this->value instanceof ENVInterface) {
            return $this->value->get();
        }
        return $this->value;
    }
}