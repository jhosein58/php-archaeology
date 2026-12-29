<?php

namespace NebuBin\Helpers;

use NebuBin\Core\File\File;

class FileHelper
{
    public static function open(string $path, string $mode)
    {
        return fopen($path, $mode);
    }
    public static function getResource(File $file){
        return $file->get();
    }
    public static function openBinary($path){
        return static::open($path, 'rb+');
    }
    public static function createAndOpenBinary($path){
        return static::open($path, 'wb+');
    }
    public static function writeBinary(File $file, string $mode, mixed $data): void
    {
        fwrite(self::getResource($file), pack($mode, $data));
    }
    public static function read(File $file, int $len): ?string{
        $read = fread(self::getResource($file), $len);
        if (!$read) {
            return null;
        }
        return $read;
    }
    public static function readBinary(File $file, string $mode, ?int $length = null, bool $val = false): mixed
    {
        $read = self::read($file, $length);
        if (!$read) {
            return null;
        } else {
            $result = unpack($mode, $read);
             return $val ? $result : $result[1];
        }
    }
    public static function goTo(File $file, int $pos, mixed $options = null): void
    {
        fseek(self::getResource($file), $pos, $options);
    }
    public static function goToEnd(File $file): void
    {
        self::goTo($file, 0, SEEK_END);
    }
    public static function pos(File $file): ?int
    {
        return ftell(self::getResource($file));
    }
}