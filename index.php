<?php

require __DIR__."/inc/all.inc.php";

$test=gen_names_overview();
?>

<?php require __DIR__."/view/header.php"; ?>
<ol class="names">
<?php foreach($test as $row): ?>
  <?php $word=strtolower($row['Name']) ?>
  <li>
    <a href="name.php?<?= http_build_query(['name'=>$word]) ?>"><?= e($word)?></a>
  </li>
  <?php endforeach; ?>
</ol>
<?php require __DIR__."/view/footer.php"; ?>