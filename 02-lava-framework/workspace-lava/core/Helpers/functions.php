<?php
require_once  'core/Compiler/lib/Obfuscator.php';
use Wimil\JSObfuscator;

function getTag($code, $tag)
{
    $start = strpos($code, "<$tag>") + strlen($tag) + 2;
    $end = strpos($code, "</$tag>");
    return substr($code, $start, $end - $start);
}
function jsEncode($filePath, $rmImport = false){
    $lines = file($filePath);
    if($rmImport){
        $linesCount = 0;
        foreach ($lines as $line) {
            if(str_contains($line, 'import')){
                unset($lines[$linesCount]);
            }
            $linesCount++;
        }
    }
    $lavaCode = implode("", $lines);
    $hunter = new JSObfuscator($lavaCode);
    $obsfucated = $hunter->Obfuscate();
    return $obsfucated;
}
function jsEncodeWithCode($code){
    $lavaCode = $code;
    $hunter = new JSObfuscator($lavaCode);
    $obsfucated = $hunter->Obfuscate();
    return $obsfucated;
}
function js($filePath, $rmImport = false){
    $lines = file($filePath);
    if($rmImport){
        $linesCount = 0;
        foreach ($lines as $line) {
            if(str_contains($line, 'import')){
                unset($lines[$linesCount]);
            }
            $linesCount++;
        }
    }
    $lavaCode = implode("", $lines);
    return "<script>" . $lavaCode . "</script>";
}
function htmlEncode($code){
    $hunter = new JSObfuscator($code, true);
    $obsfucated = $hunter->Obfuscate();
    return "<script>" . $obsfucated . "</script>";
}