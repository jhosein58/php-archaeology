<?php

use \apiUnitTester\apiUnitTester;

import_plugin('apiUnitTester');

$tester = new apiUnitTester();
$tester->setMethod('POST');
$tester->setUrl('http://ahmadi-team.ir/api/login');
$tester->setData([
    'user' => 'master',
    'pass' => '123456',
]);

//$tester->test();
?>

<html>
<form action='http://ahmadi-team.ir/api/login' method="post">
    <input name="user">
    <input name="pass">
    <button type="submit">sub</button>
</form>
</html>

