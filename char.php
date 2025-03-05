<?php

require __DIR__."/inc/all.inc.php";

$letter= strtoupper((string)($_GET['letter'] ?? ""));
if(strlen($letter) > 1){
  $letter=$letter[0];
}
if(strlen($letter)===0){
  header("Location:index.php");
}
$prePage=10;
$page=(int)($_GET['page']?? 1 );
$test=get_names($letter,$page,$prePage);
$count=count_name_by_initial($letter);
render("char.view",[
  "letter"=>$letter,
  "test"=>$test,
  "pagination"=>[
    'page'=>$page,
    'count'=>$count,
    'prePage'=>$prePage
  ]
])
?>
