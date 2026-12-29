<?php

require 'lib/autoload.php';

use NebuUtil\Support\Facades\Arr;
var_dump(Arr::merge(['a' => 1,'b' => 2, 'c' => 3], ['b' => 200]));

