<?php

require __DIR__."/inc/all.inc.php";

$alphabet= gen_alphabet();
$test=$pdo->prepare("SELECT * FROM popular_baby_names");
$test->execute();
$test=$test->fetch();
// var_dump($test);
?>

<?php require __DIR__."/view/header.php"; ?>