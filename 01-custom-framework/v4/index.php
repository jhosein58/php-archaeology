<?php
require 'engine/Core/launcher.php';
$launcher = new Launcher();
if($launcher->start() !== 0){
    die("error");
}




