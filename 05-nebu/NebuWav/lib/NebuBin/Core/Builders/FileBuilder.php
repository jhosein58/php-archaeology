<?php

namespace NebuBin\Core\Builders;

use NebuBin\Core\File\File;
use NebuBin\Helpers\FileHelper;

class FileBuilder
{
    public File $file;
    public function __construct(File $file){
        $this->file = $file;
    }
    public function goTo(int $pos): FileBuilder{
        FileHelper::goTo($this->file, $pos);
        return $this;
    }
    public function goToEnd(): FileBuilder{
        FileHelper::goToEnd($this->file);
        return $this;
    }
    public function write(string $mode, mixed $data): FileBuilder{
        FileHelper::writeBinary($this->file, $mode, $data);
        return $this;
    }
    public function pos(): ?int{
        return FileHelper::pos($this->file);
    }
    public function read(string $mode, int $len, bool $val = false): mixed{
        return FileHelper::readBinary($this->file, $mode, $len, $val);
    }
    public function readRaw(int $len): ?string{
        return FileHelper::read($this->file, $len);
    }
}