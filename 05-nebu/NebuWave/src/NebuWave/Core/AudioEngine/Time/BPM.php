<?php

namespace NebuWave\Core\AudioEngine\Time;

use NebuMath\Standard\Analysis\Comparisons\MinMax;

class BPM
{
    private float $bpm;
    private int $beatsPerBar;

    public function __construct(float $bpm = 120.0, int $beatsPerBar = 4)
    {
        $this->setBPM($bpm);
        $this->setBeatsPerBar($beatsPerBar);
    }

    public function getBPM(): float
    {
        return $this->bpm;
    }

    public function getBeatsPerBar(): int
    {
        return $this->beatsPerBar;
    }
    public function normalize($val): float{
        return MinMax::max(1, $val);
    }
    public function setBPM(float $bpm): void
    {
        $this->bpm = $this->normalize($bpm);
    }

    public function setBeatsPerBar(int $beatsPerBar): void
    {
        $this->beatsPerBar = $this->normalize($beatsPerBar);
    }

    public function beatDuration(): float
    {
        return 60.0 / $this->bpm;
    }

    public function barDuration(): float
    {
        return $this->beatsPerBar * $this->beatDuration();
    }

    public function beats(float $beats): float
    {
        return $beats * $this->beatDuration();
    }

    public function bars(float $bars): float
    {
        return $bars * $this->barDuration();
    }
}
