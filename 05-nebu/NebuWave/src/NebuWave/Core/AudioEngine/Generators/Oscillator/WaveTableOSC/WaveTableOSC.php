<?php

namespace NebuWave\Core\AudioEngine\Generators\Oscillator\WaveTableOSC;

use NebuMath\Facades\Trigonometry;
use NebuMath\Standard\Conversion\Angle\AngleNormalizer;
use NebuMath\Standard\Conversion\Angle\Degree;
use NebuWave\Core\DSP\WaveGenerator;
use NebuWave\Core\PCM\PCM;

class WaveTableOSC
{
    public static function make(array $options, PCM $pcm, array ...$harmonics): WaveGenerator{
        $func = [];

        $numHarmonic = 1;
        foreach($harmonics as $harmonic){
            $func[] = fn ($t) => $harmonic[0] * sin(($t * $numHarmonic) + AngleNormalizer::normalizeRadians(Degree::toRadian($harmonic[1])));
            $numHarmonic++;
        }

        return new WaveGenerator(function ($t) use ($func){
            $res = 0;
            $nf = 0;
            foreach($func as $f){
                $res = $res + $f($t);
                $nf++;
            }
            $res = $res / $nf;
            return [$res, $res];
        }, $pcm, $options);
    }
}