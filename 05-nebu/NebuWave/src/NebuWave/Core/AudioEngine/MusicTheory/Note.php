<?php

namespace NebuWave\Core\AudioEngine\MusicTheory;

class Note
{
    public static array $noteToMidi = [
        "C"  => 0, "C#" => 1, "D"  => 2, "D#" => 3, "E"  => 4, "F"  => 5,
        "F#" => 6, "G"  => 7, "G#" => 8, "A"  => 9, "A#" => 10, "B"  => 11
    ];

    public static function toMidi(string $note, int $octave): int
    {
        return (12 * ($octave)) + self::$noteToMidi[$note];
    }
}