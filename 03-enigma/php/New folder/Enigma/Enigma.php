<?php


require 'vendor/autoload.php';

use core\Interpreter;

$EnigmaCode = @fopen(__DIR__ . "/../main.e", "r");

if ($EnigmaCode) {
    while ($line = fgets($EnigmaCode)) {

        Interpreter::interpret($line);

    }
}
