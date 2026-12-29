<?php

namespace NebuBin\Core\File;

class File
{
    public string $path;
    public $file;
    public function __construct(string $path, $file){
        $this->path = $path;
        $this->file = $file;
    }
    public function get(){
        return $this->file;
    }


}