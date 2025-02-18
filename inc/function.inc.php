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
?>