<?php

require 'lib/autoload.php';


use NebuDB\NDB;

$db = new NDB('test.ndb');


//for ($i = 1; $i <= rand(20, 50); $i++) {
//    $tableName = "tbl_" . $i;
//    $fields = rand(1, 10);
//
//    $db->table($tableName, function ($table) use ($fields) {
//        for ($i = 0; $i < $fields; $i++) {
//            $table->int('field' . $i);
//        }
//    });
//
//    for ($j = 1; $j <= rand(2, 500); $j++) {
//        $field = [];
//        for ($k = 0; $k <= $fields; $k++) {
//            $field[] = ['type' => 'int', 'value' => rand()];
//        }
//        $db->newRecord($tableName, $field);
//    }
//}

$db->table('Users', function ($table)  {
    $table->string('username');
    $table->string('password');
});

$db->newRecord('Users', [
    ['type' => 'string', 'value' => 'jhosein58'],
    ['type' => 'string', 'value' => '12345678']
]);
$db->newRecord('Users', [
    ['type' => 'string', 'value' => 'flatrov'],
    ['type' => 'string', 'value' => 'hello123123']
]);
$db->newRecord('Users', [
    ['type' => 'string', 'value' => 'mamad'],
    ['type' => 'string', 'value' => '#$%^^RamxSakht981247']
]);

$db->table('Mobile Number', function ($table)  {
    $table->int('phone');
});
$db->newRecord('Mobile Number', [
    ['type' => 'int', 'value' => 9335642492],
]);
$db->newRecord('Mobile Number', [
    ['type' => 'int', 'value' => 936403445],
]);
$db->newRecord('Mobile Number', [
    ['type' => 'int', 'value' => 7456254534],
]);
$db->newRecord('Mobile Number', [
    ['type' => 'int', 'value' => 93643463445],
]);

echo  'All Table Count: ' . $db->getHeaders()['tableCount'] . '<br>';
echo  'All Record Count: ' . $db->getHeaders()['recordsCount'] . '<br>';
foreach ($db->findAllTables() as $table => $val) {
    echo '<details style="padding: 10px; margin: 20px; background-color: #dadada; width: fit-content">';
    echo "<summary style='font-size: 32px; color: red'>$table</summary>";
    foreach ($db->fetchAll($table) as $data) {
        foreach ($data as $column => $value) {
            echo $column . ": " . $value . "<br>";
            echo "<br>";
        }
        echo '<hr>';
    }
    echo '</details>';
}