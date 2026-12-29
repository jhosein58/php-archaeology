<?php

namespace Nebula\Http;

class Response
{
    protected array $statusCode = [
        200 => 'OK',

        400 => 'Bad Request',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        408 => 'Request Timeout',
        415 => 'Unsupported Media Type',

        500 => 'Internal Server Error',
        503 => 'Service Unavailable',
    ];


    private function SetContentType($type)
    {
        header("Content-Type: $type");
    }
    public function json($data = null, $status = 200): string{
        $this->statusCode($status);
        $this->SetContentType("application/json");
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
    public function statusCode(int $status_code): void{
        if(isset($this->statusCode[$status_code])){
            http_response_code($status_code);
        }
    }
}