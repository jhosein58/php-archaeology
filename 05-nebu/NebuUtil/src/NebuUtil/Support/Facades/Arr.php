<?php

namespace NebuUtil\Support\Facades;
use NebuUtil\Tools\Array\ArrayUtils;
class Arr
{
    public static function merge(array ...$array): array{
        return ArrayUtils::merge(...$array);
    }
    public static function len(array $arr = []): int{
        return ArrayUtils::len($arr);
    }
}