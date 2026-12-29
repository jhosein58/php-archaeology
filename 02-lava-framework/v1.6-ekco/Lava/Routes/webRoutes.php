<?php

use Lava\Core\Route;


Route::get('/user/{id}', function($id) {
    echo "User ID: " . $id;
});

Route::get('/file/*', function($path) {
    echo "File path: " . $path;
});

Route::get('/optional/?', function() {
    echo "This is an optional route.";
});



// add api path
//Route::post('/api/sign-up', 'mainController@doSignUp');
//Route::post('/api/login', 'mainController@doLogin');
//Route::post('/api/newQst/{token}','mainController@makeNewQuestion');
//Route::post('/api/getQst/{token}','mainController@getQuestions');
//Route::post('/api/getMe/{token}','mainController@getLoginInfo');







