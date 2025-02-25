<?php

function e($value){
  return htmlspecialchars($value,ENT_QUOTES,'UTF-8');
}

// function to generate alphabet links

function gen_alphabet(){
  $A= ord('A'); 
  $Z= ord('Z');
  $output = [];
  for($x=$A;$x<=$Z;$x++){
    $output[]=chr($x);
  }
  return $output;
}

function get_names($letter):array{
  global $pdo;
  $test=$pdo->prepare("SELECT DISTINCT `Name` FROM `popular_baby_names` WHERE `Name` LIKE :expr ORDER BY `Name` ASC; ");
  $test->bindValue(":expr", $letter."%");
  $test->execute();
  $test=$test->fetchAll();
  return $test;
}

function get_name_entries(string $name):array{
  global $pdo;
  $stsm=$pdo->prepare('SELECT *  FROM `popular_baby_names` WHERE `Name` = :name ORDER BY `Years` ASC;');
  $stsm->bindValue(":name",$name);
  $stsm->execute();
  return $stsm->fetchAll(PDO::FETCH_ASSOC);

}

function gen_names_overview():array{
  global $pdo;
  $stsm=$pdo->prepare('SELECT Name, SUM(`Count`) AS `sum`FROM `popular_baby_names` GROUP BY `Name`ORDER BY `sum` DESC LIMIT 10;');
  $stsm->execute();
  return $stsm->fetchAll(PDO::FETCH_ASSOC);
}
function render($view,$test){
  extract($test);
  ob_start();
  require __DIR__."/../view/pages/".$view.".php";
  $contents=ob_get_clean();
  
  $alphabet= gen_alphabet();
  require __DIR__."/../view/layout/main.view.php";

  
}
?>