<?php

namespace core;
use core\statements\printStatement;
class Interpreter extends Parser
{
    public static function interpret(string $code): void
    {
        $parseTree = self::parse($code);

        if (isset($parseTree[0]) and $parseTree[0]['value'] == 'print') {
            if($parseTree[1]['type'] == 'string' or $parseTree[1]['type'] == 'number'){
                if($parseTree[1]['type'] == 'string' ){
                    $parseTree[1]['value'] = trim($parseTree[1]['value'], '"');
                }
                (new printStatement($parseTree[1]['value']))->execute();
            }
        }
    }
}