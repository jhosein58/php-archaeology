<?php

use Lava\Core\Route;

// load index file
//Route::get('/*', fn() => controller('mainController@main'));
Route::get('/*', fn() => view('index'));
