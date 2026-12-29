<?php


require 'lib/autoload.php';


use NebuCli\NebuCliApp;
use NebuCli\Support\Facades\Style;

$app = new NebuCliApp();
$p = $app->cli;
$p->print();
foreach ([1,2,3,4,5,6,7,8, 9] as $j){
    for ($i = 0; $i < 29; $i++) {
        if ($j == 5 and $i == 12){
            $p->print('H', Style::color('#fff', [30,148,30 + ($i * 4)]), 0);
            continue;
        }
        if ($j == 5 and $i == 13){
            $p->print('e', Style::color('#fff', [30,148,30 + ($i * 4)]), 0);
            continue;
        }
        if ($j == 5 and $i == 14){
            $p->print('l', Style::color('#fff', [30,148,30 + ($i * 4)]), 0);
            continue;
        }
        if ($j == 5 and $i == 15){
            $p->print('l', Style::color('#fff', [30,148,30 + ($i * 4)]), 0);
            continue;
        }
        if ($j == 5 and $i == 16){
            $p->print('o', Style::color('#fff', [30,148,30 + ($i * 4)]), 0);
            continue;
        }



        $p->print(' ', Style::color('#fff', [190,88,30 + ($i * 4)]), 0);
    }
    $p->print();
}

