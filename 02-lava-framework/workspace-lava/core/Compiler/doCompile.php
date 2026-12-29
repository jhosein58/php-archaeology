<?php
require_once __DIR__ . '/lib/Obfuscator.php';

function build(){
    $htmlTemplate = file_get_contents(__DIR__ . "/tmp.html");
    $htmlCode = $htmlTemplate;
    $encodedJs = '';

    // add js recurses
    $jsCode = file_get_contents('core/Library/LavaUi.js');
    $jsCode .= file_get_contents('core/Library/LavaVirtualDom.js');
    $jsCode .= file_get_contents('core/Library/LavaRouter.js');

    foreach(scandir('src/') as $file){
        if(str_ends_with($file, '.lava.js')){
            $jsTmp = file('src/' . $file);
            $c = 0;
            foreach($jsTmp as $cl){
                if(str_contains($cl, 'import')){
                    unset($jsTmp[$c]);
                }
                $c++;
            }
            $jsTmp = implode('', $jsTmp);
            $jsCode .= $jsTmp;
        }
    }
    $jsCode .= file_get_contents('core/Library/Launcher.js');
    $encodedJs = jsEncodeWithCode($jsCode);

    $htmlCode  = str_replace('***PutJsHere***', '<script>' . $encodedJs . "</script>", $htmlTemplate);
    fwrite(fopen('build/index.html', 'w'), $htmlCode);
    
}



