<?php

namespace NebuWav\PCM\Drivers\Interface;
interface PCMEncoderInterface
{
    public function encode(float $value): int;
    public function decode(int $byte): float;
}