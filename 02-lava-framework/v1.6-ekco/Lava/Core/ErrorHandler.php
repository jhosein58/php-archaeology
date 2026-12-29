<?php

namespace Lava\Core;

class ErrorHandler {
    private static function setUpHandler(): void
    {
        Screen::clean();
        Response::errorResponse();
    }
    public static function handleException($exception) {
        self::setUpHandler();

        echo "500 Internal Server Error";
        echo "<pre>";
        echo "Exception: " . $exception->getMessage() . "\n";
        echo "In file: " . $exception->getFile() . "\n";
        echo "On line: " . $exception->getLine() . "\n";
        echo "Stack trace:\n" . $exception->getTraceAsString();
        echo "</pre>";
    }

    public static function handleError($errno, $errstr, $errfile, $errline) {
        self::setUpHandler();

        echo "500 Internal Server Error";
        echo "<pre>";
        echo "Error [$errno]: $errstr\n";
        echo "In file: $errfile\n";
        echo "On line: $errline\n";
        echo "</pre>";
    }

    public static function handleShutdown() {
        $error = error_get_last();
        if ($error !== null) {
            self::setUpHandler();

            echo "500 Internal Server Error";
            echo "<pre>";
            echo "Shutdown error: " . $error['message'] . "\n";
            echo "In file: " . $error['file'] . "\n";
            echo "On line: " . $error['line'] . "\n";
            echo "</pre>";
        }
    }
}
