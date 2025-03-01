<?php

try{
  $pdo=new PDO('mysql:host=localhost;dbname=name','root','',[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION
  ]);
}catch(PDOException $e){
  die('Error: '.$e->getMessage());
}

?>