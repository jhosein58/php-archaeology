<?php

namespace NebuWave\Core\AudioEngine\MusicTheory;

use NebuMath\Facades\Operation;

class Frequency
{
    public static function fromMidi(int $midiNote): float
    {
        return 440.0 * pow(2, ($midiNote - 69) / 12);
    }

    public static function fromNote(string $note, int $octave): float
    {
        $midi = Note::toMidi($note, $octave);
        return self::fromMidi($midi);
    }
}