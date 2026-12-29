<?php

namespace NebuBin\Core\Factories;

use NebuBin\Core\File\File;
use NebuBin\Helpers\FileHelper;

class FileFactory
{
    public static function make(string $path): File{

        if (!file_exists($path)) {
            $file = FileHelper::createAndOpenBinary($path);
        } else {
            $file =  FileHelper::openBinary($path);
        }

        return new File($path, $file);
    }
}