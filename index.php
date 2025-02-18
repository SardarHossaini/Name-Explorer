<?php

require __DIR__."/inc/all.inc.php";

$letter= strtoupper((string)($_GET['letter'] ?? ""));
if(strlen($letter) > 1){
  $letter=$letter[0];
}

$test=$pdo->prepare("SELECT DISTINCT `Name` FROM `popular_baby_names` WHERE `Name` LIKE :expr ORDER BY `Name` ASC; ");
$test->bindValue(":expr", $letter."%");
$test->execute();
$test=$test->fetchAll();
?>

<?php require __DIR__."/view/header.php"; ?>
<ul class="names">
  <?php foreach($test as $row): ?>
    <li>
      <a href="name.php?<?php http_build_query(['name'=>$row['Name']]) ?>"><?= e($row['Name']) ?></a>
      
    </li>
  <?php endforeach; ?>
</ul>