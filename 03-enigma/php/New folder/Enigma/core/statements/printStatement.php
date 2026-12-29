<?php

namespace core\statements;
use core\statements\templates\StatementInterface;

class printStatement implements StatementInterface
{
    private string $str;
    public function __construct(string $prompt)
    {
        $this->str = $prompt;
    }
    public function execute(): void
    {
        echo $this->str;
    }
}