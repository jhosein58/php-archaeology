<?php

require 'lib/autoload.php';

use NebuWav\Facades\Wav;


$wav = Wav::open('test.wav');


var_dump($wav->samplesCount());