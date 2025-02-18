<?php

require __DIR__."/inc/all.inc.php";
$test=$pdo->prepare("SELECT * FROM popular_baby_names");
$test->execute();
$test=$test->fetch();
var_dump($test);
?>