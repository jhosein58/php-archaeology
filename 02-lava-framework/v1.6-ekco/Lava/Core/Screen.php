<?php

namespace Lava\Core;

class Screen
{
    public static function clean(): void
    {
        while (ob_get_level()) {
            ob_end_clean();
        }
    }
}