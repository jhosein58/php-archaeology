<?php

require 'lib/autoload.php';


use NebuBin\Facades\File;

$file = File::open('hello_world.txt');
$file->goTo(0);
for ($i = 0; $i < 1000000000; $i++){
    $file->write('a*', 'A');
}