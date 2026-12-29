<?php

namespace NebuCli\Core\Cli\Styling\Components\Format;

use NebuCli\Core\Cli\Styling\Components\Format\Collections\FormatCollection;
use NebuCli\Core\Cli\Styling\Interface\StyleComponentInterface;
class Format implements StyleComponentInterface
{
    public FormatCollection $collection;
    public array $formats = [];

    public function __construct(array $formats)
    {
        $this->formats = $formats;
        $this->collection = new FormatCollection;
    }
    public function get(): string{
        $result = "";
        foreach ($this->formats as $format) {
            $result .= $this->collection->formats[$format] ?? "";
        }
        return $result;
    }
}