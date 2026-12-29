<?php

$err = 0;

foreach(scandir('src/') as $file){
    if(str_ends_with($file, '.lava.js')){
        $old = file_get_contents('core/Compiler/tmp/' . $file);
        $new = file_get_contents('src/' . $file);

        if($old != $new){
            fwrite(fopen('core/Compiler/tmp/' . $file, 'w'), $new);
            $err = 1;
            break;
        }
    }
}

if($err == 1){
    echo 1;
}else{
    echo 0;
}
