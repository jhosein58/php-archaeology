<?php
$router = new Router();

//$router->add('/', "page1");
// or
$router->add('/', "@welcome");

$router->load();
unset($router);