<?php

namespace core;

abstract class Parser extends Lexer
{
    public static function parse($code): array
    {
        $tokens = self::lex($code);
        $parseTree = self::parseExpression($tokens);
        return $parseTree;
    }

    private static function parseExpression(array $tokens)
    {
        $tokens = self::processParentheses($tokens);
        $tokens = self::processOperators($tokens);
        return $tokens;
    }

    private static function processParentheses(array $tokens): array
    {
        $newTokens = [];
        $openParenthesis = 0;
        $currentExpression = [];

        foreach ($tokens as $token) {
            if ($token['value'] == '(') {
                $openParenthesis++;
            } elseif ($token['value'] == ')') {
                $openParenthesis--;
            }

            if ($openParenthesis > 0 || $token['value'] == '(' || $token['value'] == ')') {
                $currentExpression[] = $token;
            } else {
                $newTokens[] = $token;
            }
        }

        if (!empty($currentExpression)) {
            $newTokens[] = ['type' => 'parentheses', 'value' => self::parseExpression($currentExpression)];
        }

        return $newTokens;
    }

    private static function processOperators(array $tokens): array
    {
        $newTokens = [];
        $currentValue = array_shift($tokens);

        while (count($tokens) > 0) {
            $token = array_shift($tokens);

            if ($token['type'] == 'operator') {
                $currentValue = [
                    'type' => 'operation',
                    'operator' => $token['value'],
                    'left' => $currentValue,
                    'right' => array_shift($tokens)
                ];
            } else {
                $newTokens[] = $currentValue;
                $currentValue = $token;
            }
        }

        $newTokens[] = $currentValue;
        return $newTokens;
    }
}
