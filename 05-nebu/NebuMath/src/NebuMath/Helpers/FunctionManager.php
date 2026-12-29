<?php

namespace NebuMath\Helpers;

class FunctionManager
{
    public static function run($class, ...$args){
        return $class::calculate(...$args);
    }
}