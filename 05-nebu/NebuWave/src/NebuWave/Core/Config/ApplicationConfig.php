<?php

namespace NebuWave\Core\Config;

class ApplicationConfig
{
    public static array $defaultHeader = [
        'bitDepth' => 16,
        'numChannels' => 2,
        'sampleRate' => 44100,
        'format' => 1,
    ];
    public static float $bpm = 130;
    public static float $beatsPerMeasure = 4;
}