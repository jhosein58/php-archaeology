<?php

namespace NebuWav\Wav;
use NebuBin\Facades\File;
use NebuWav\Wav\File\Wav;
class WavFileFactory
{
    public static function make(string $path, array $headers = []): Wav{
        return new Wav(File::open($path), $headers);
    }
}