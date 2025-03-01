<?php

require __DIR__."/inc/all.inc.php";
$name=(string) ($_GET['name']??'');
if(empty($name)){
  header('Location:index.php');
  die();
}

$name_list=get_name_entries($name);

render("name.view",[
  "name"=>$name,
  "letter"=>$name[0],
  "name_list"=>$name_list,
])

?>

