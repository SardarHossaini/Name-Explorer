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
?>

<?php require __DIR__."/view/header.php"; ?>
<ul class="names">
  <?php foreach($test as $row): ?>
    <?php $word=strtolower($row['Name']) ?>
    <li>
       <a href="name.php?<?php echo http_build_query(['name'=>$word])?>"><?= e($word)?></a>
    </li>
  <?php endforeach; ?>
</ul>

<?php require __DIR__."/view/footer.php"; ?>