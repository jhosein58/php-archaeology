<?php

namespace NebuMath\Standard\Conversion\BitPacking\Packing\Interfaces;

interface PackableInterface
{
    public function pack(mixed $data): string;
    public function unpack(string $data): mixed;
}