<?php

namespace NebuWave\Core\DSP;

use NebuMath\Facades\Constants;
use NebuMath\Facades\Operation;
use NebuMath\Standard\Analysis\Comparisons\MinMax;
use NebuWave\Core\AudioEngine\MusicTheory\Midi\Midi;
use NebuWave\Core\AudioEngine\ValueSource\Val;
use NebuWave\Core\Config\ApplicationConfig;
use NebuWave\Core\PCM\PCM;

class WaveGenerator
{
    private $wave;
    private PCM $pcm;
    private int $numChannels;
    private int $sampleRate;
    private const AMP = 1;

    private array $options;
    public function __construct(callable $waveFunction,PCM $pcm, array $options = []){
        $this->wave = $waveFunction;
        $this->pcm = $pcm;
        $this->sampleRate = ApplicationConfig::$defaultHeader['sampleRate'];
        $this->numChannels = ApplicationConfig::$defaultHeader['numChannels'];

        $this->options = [
            'value' => $options['value'] ?? new Val(1),
        ];

    }
    private function omega(int|float $f): int|float{
        return Operation::multiply(2, Constants::PI, $f);
    }
    private function calPos(int $n): float
    {
        return Operation::divide($n, $this->sampleRate);
    }
    public function genOneFrame(int $f, int $pos): array{
        $arr = call_user_func($this->wave, Operation::multiply($this->omega($f), $this->calPos($pos)));
        $res = [];
        foreach ($arr as $item){
            $res[] = $item * $this->options['value']->get();
        }
        return $res;
    }
    public function generate(int $f, float $t): PCM{

        $this->options["value"]->reset();

        $duration = MinMax::max(0, Operation::multiply($this->sampleRate, $t));
        for($i = 0; $i < $duration; $i++){
            $this->pcm->add(...$this->genOneFrame($f, $i));
        }
        return $this->pcm;
    }
}