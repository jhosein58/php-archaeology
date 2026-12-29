<?php

namespace Lava\Core;

class Response
{
    public static function setStatusCode(int $code): void{
        http_response_code($code);
    }
    public static function notFoundResponse(): void{
        http_response_code(404);
    }
    public static function errorResponse(): void{
        http_response_code(500);
    }
}