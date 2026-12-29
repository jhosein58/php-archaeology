<?php

namespace NebuWave\Core\AudioEngine\ValueSource\Envelope;

use NebuMath\Standard\Analysis\Comparisons\MinMax;
use NebuWave\Core\AudioEngine\ValueSource\Envelope\Interface\ENVInterface;
use NebuWave\Core\Config\ApplicationConfig;

class ArEnv implements ENVInterface
{
    private int $sampleRate;
    private int $pos = 0;
    private array $attack;
    private array $release;
    private float $val = 0;
    private ?float $attackStep = null;
    private ?float $releaseStep = null;
    public function __construct(array $attack, array $release)
    {
        $this->sampleRate = ApplicationConfig::$defaultHeader['sampleRate'];
        $this->attack = $attack;
        $this->release = $release;
    }
    public function reset(): void{
        $this->pos = 0;
        $this->val = 0;
    }
    private function increasePos(): void{
        $this->pos += 1;
    }
    private function calTime(float $t): float{
        return $this->sampleRate * $t;
    }
    private function calStepA(array $val): float{
        if ($this->attackStep === null){
            $this->attackStep = ($val[0] - $this->val) / ($this->calTime($val[1]));
            $this->val -= $this->attackStep;
        }
        return $this->attackStep;
    }
    private function calStepR(array $val): float{
        if ($this->releaseStep === null){
            $this->releaseStep = ($val[0] - $this->val) / $this->calTime($val[1]);
        }
        return $this->releaseStep;
    }
    private function canSendRelease(): bool{
        return $this->pos > $this->calTime($this->attack[1]) + 1;
    }
    public function get(): float{
        $this->increasePos();

        if ($this->canSendRelease()) {
            if ($this->val < $this->release[0]){
                return $this->release[0];
            }
            $this->val += $this->calStepR($this->release);
        }else{
            $this->val += $this->calStepA($this->attack);
        }

        return MinMax::max(0, $this->val);
    }
}