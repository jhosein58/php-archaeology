<?php

namespace NebuUtil\Tools\Array;
class ArrayUtils
{
    public static function merge(array ...$arrays): array{
        $result = [];
        foreach($arrays as $array){
            foreach($array as $key => $value){
                $result[$key] = $value;
            }
        }
        return $result;
    }
    public static function len(array $arr): int{
        $len = 0;
        foreach($arr as $_){
            $len++;
        }
        return $len;
    }
}