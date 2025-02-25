<?php

require __DIR__."/inc/all.inc.php";

$test=gen_names_overview();
?>

<?php require __DIR__."/view/header.php"; ?>

<h1>Most common names:</h1>
<ol class="names">
<?php foreach($test as $row): ?>
  <?php $word=strtolower($row['Name']) ?>
  <li>
    <a href="name.php?<?= http_build_query(['name'=>$word]) ?>"><?= e($word)?></a>
  </li>
  <?php endforeach; ?>
</ol>

<?php
function render($view,$name){
  ob_start();
  require __DIR__."/view/pages/".$view.".php";
  $contents=ob_get_contents();
  return $contents;
}
$name="Sardar Hossaini";
render('test',$name);

?>
<?php require __DIR__."/view/footer.php"; ?>