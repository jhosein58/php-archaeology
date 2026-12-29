<?php

namespace core;

abstract class Lexer
{
    private static array $tokenTypes = [
        'operator',
        'keyword',
        'string',
        'number',
        'unknown',
        'variable',
        'parenthesis',
    ];

    private static array $reservedKeywords = [
        'print'
    ];

    private static array $operators = [
        '+',
        '-',
        '*',
        '/',
        '=',
    ];


    public static function lex(string $code)
    {
        $tokens = [];
        $pattern = '/(".*?"|\'.*?\'|[a-zA-Z_][a-zA0-9_]*|\d+|\+|\-|\*|\/|\=|\(|\)|\s+)/';

        preg_match_all($pattern, $code, $matches);

        foreach ($matches[0] as $match) {

            if (trim($match) === '') {
                continue;
            }

            if (in_array($match, self::$reservedKeywords)) {
                $tokens[] = ['type' => 'keyword', 'value' => $match];
            }

            elseif (in_array($match, self::$operators)) {
                $tokens[] = ['type' => 'operator', 'value' => $match];
            }

            elseif (is_numeric($match)) {
                $tokens[] = ['type' => 'number', 'value' => $match];
            }

            elseif (preg_match('/^".*?"$/', $match) || preg_match("/^'.*?'$/", $match)) {
                $tokens[] = ['type' => 'string', 'value' => $match];
            }

            elseif (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $match)) {
                $tokens[] = ['type' => 'variable', 'value' => $match];
            }

            elseif ($match === '(' || $match === ')') {
                $tokens[] = ['type' => 'parenthesis', 'value' => $match];
            }

            else {
                $tokens[] = ['type' => 'unknown', 'value' => $match];
            }
        }

        return $tokens;
    }
}
