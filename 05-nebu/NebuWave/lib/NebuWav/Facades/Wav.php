<?php

namespace NebuWav\Facades;

use NebuWav\Wav\WavFileFactory;
use NebuWav\Wav\File\Wav as WavFile;
class Wav
{
    public static function open(string $path, array $headers = []): WavFile{
        return WavFileFactory::make($path, $headers);
    }
}