<?php

require __DIR__."/inc/all.inc.php";

$letter= strtoupper((string)($_GET['letter'] ?? ""));
if(strlen($letter) > 1){
  $letter=$letter[0];
}
if(strlen($letter)===0){
  header("Location:index.php");
}
$test=get_names($letter);
render("char.view",[
  "letter"=>$letter,
  "test"=>$test,
])
?>
