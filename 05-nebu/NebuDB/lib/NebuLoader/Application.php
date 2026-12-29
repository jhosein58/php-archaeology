<?php

namespace NebuLoader;

class Application
{
    public $loader;
    public $config;
    public function __construct(public $configs, public $basePath)
    {
        $this->loader = new StaticLoader($this->basePath);
        $this->config = new Config($this->configs);

        $this->loader->setPrefixes($this->config);
    }
    public function registerAutoloader($classLoader){
        spl_autoload_register($classLoader);
    }
}