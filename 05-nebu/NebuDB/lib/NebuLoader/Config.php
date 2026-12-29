<?php

namespace NebuLoader;
class Config
{
    public function __construct(public $configs)
    {
    }
    public function getPrefixes(){
        return $this->configs['psr-4'];
    }
    public function getDependencies(){
        return $this->configs['require'];
    }
}