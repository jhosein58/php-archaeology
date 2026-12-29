<?php

namespace NebuWav\Wav\Configs;

class Header
{
    public static array $headers = [

        // RIFF Header
        'ChunkID' => ['A4', 4, 0],
        'ChunkSize' => ['V', 4, 4],
        'Format' => ['A4', 4, 8],

        // FMT Subchunk
        'Subchunk1ID' => ['A4', 4, 12],
        'Subchunk1Size' => ['V', 4, 16],
        'AudioFormat' => ['v', 2, 20],
        'NumChannels' => ['v', 2, 22],
        'SampleRate' => ['V', 4, 24],
        'ByteRate' => ['V', 4, 28],
        'BlockAlign' => ['v', 2, 32],
        'BitsPerSample' => ['v', 2, 34],

        // Data Subchunk
        'Subchunk2ID' => ['A4', 4, 36],
        'Subchunk2Size' => ['V', 4, 40],

    ];
    public static array $default = [
        'AudioFormat' => 1,
        'NumChannels' => 2,
        'SampleRate' => 44100,
        'BitsPerSample' => 16
    ];
    public static array $init = [

        // RIFF Header
        'ChunkID' => 'RIFF',
        'ChunkSize' => 36,
        'Format' => 'WAVE',

        // FMT Subchunk
        'Subchunk1ID' => 'fmt',
        'Subchunk1Size' => 16,
        'AudioFormat' => 1,
        'NumChannels' => 2,
        'SampleRate' => 44100,
        'ByteRate' => (44100 * 2 * 16) / 8,
        'BlockAlign' => (2 * 16) / 8,
        'BitsPerSample' => 16,

        // Data Subchunk
        'Subchunk2ID' => 'data',
        'Subchunk2Size' => 0,

    ];
    public static array $dataFormFactor = [
        8 => ['C', 1],
        16 => ['v', 2],
        24 => ['C3', 3],
        32 => ['f', 4],
    ];
}