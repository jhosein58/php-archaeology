<?php

namespace NebuDB\Builders;

class TableBuilder
{
    public $columns = [];
    private function appendColumn ($name, $type): void
    {
        $this->columns[$name] = $type;
    }
    public function string(string $name){
        $this->appendColumn($name, 'string');
    }
    public function int(string $name){
        $this->appendColumn($name, 'int');
    }
    public function getColumns (): array{
        return $this->columns;
    }

}