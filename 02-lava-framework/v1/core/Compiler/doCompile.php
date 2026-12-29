<?php
require_once __DIR__ . '/lib/Obfuscator.php';

function build(){
    $htmlTemplate = file_get_contents(__DIR__ . "/tmp.html");
    $htmlCode = $htmlTemplate;
    $encodedJs = '';

    // add js recurses
    $encodedJs .= jsEncode('core/Library/LavaUi.js') . "\n  ";
    $encodedJs .= jsEncode('core/Library/LavaVirtualDom.js') . "\n  ";
    $encodedJs .= jsEncode('src/main.lava.js', true). "\n  ";
    $encodedJs .= jsEncode('core/Library/Launcher.js') . "\n  ";

    $htmlCode  = str_replace('***PutJsHere***', $encodedJs, $htmlTemplate);
    fwrite(fopen('build/index.html', 'w'), $htmlCode);

}



