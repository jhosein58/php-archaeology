<?php
require "core/Helpers/functions.php";
require "core/Compiler/doCompile.php";
$t1 = microtime(true);
build();
$t2 = microtime(true);
//echo "Build completed in " . round(($t2 - $t1) * 1000, 2) ." ms";
$code = file_get_contents('build/index.html');
$jsCode = file_get_contents('core/Compiler/keepUp.html');
$code = substr_replace($code, $jsCode, strpos($code, '</body>'), 0);
echo $code;
