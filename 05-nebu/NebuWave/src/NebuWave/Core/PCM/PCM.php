<?php

namespace NebuWave\Core\PCM;

use NebuWave\Core\Config\ApplicationConfig;
use NebuUtil\Support\Facades\Arr;
use NebuWave\Core\PCM\Process\PcmNormalize;

class PCM
{
    public array $data;
    public int $bitDepth;
    public int $numChannels;
    public int $sampleRate;
    public int $format;

    public function __construct(array $data = [], array $options = [])
    {
        $config = Arr::merge(ApplicationConfig::$defaultHeader, $options);

        $this->data = $data;
        $this->bitDepth = $config['bitDepth'];
        $this->numChannels = $config['numChannels'];
        $this->sampleRate = $config['sampleRate'];
        $this->format = $config['format'];
    }
    private function isValidSample(float ...$samples): bool{
        return Arr::len($samples) === $this->numChannels;
    }
    public function add(float ...$samples): void{
        if (!$this->isValidSample(...$samples)) return;
        $this->data[] = PcmNormalize::limitRangeAll($samples);
    }
    public function get(): array{
        // Todo: Normalize data
    }
}