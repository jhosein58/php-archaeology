<?php
require "core/Helpers/functions.php";
require "core/Compiler/doCompile.php";
$t1 = microtime(true);
build();
$t2 = microtime(true);
//echo "Build completed in " . round(($t2 - $t1) * 1000, 2) ." ms";
echo file_get_contents('build/index.html');
