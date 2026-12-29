<?php

namespace NebuBin\Facades;

use NebuBin\Core\Builders\FileBuilder;
use NebuBin\Core\Factories\FileFactory;

class File
{
    public static function open(string $path): FileBuilder{
        return new FileBuilder(FileFactory::make($path));
    }
}