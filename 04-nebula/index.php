<?php

require_once "vendor/autoload.php";


use Nebula\Lib\NebulaDB\NDB;


$db = new NDB('test.ndb');

//$db->addTable('Database Table', [
//
//    'id' => ['type' => 'int'],
//    'test_col' => ['type' => 'text'],
//    'username' => ['type' => 'text'],
//    'password' => ['type' => 'int'],
//
//]);