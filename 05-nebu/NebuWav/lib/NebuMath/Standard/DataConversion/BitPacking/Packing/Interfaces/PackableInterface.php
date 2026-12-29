<?php

namespace NebuMath\Standard\DataConversion\BitPacking\Packing\Interfaces;

interface PackableInterface
{
    public function pack(mixed $data): string;
    public function unpack(string $data): mixed;
}