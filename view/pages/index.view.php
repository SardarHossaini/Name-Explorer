<div class="index-view">
  <h1 class="index-header">Most common names:</h1>
<ol class="names">
<?php foreach($test as $row): ?>
  <?php $word=strtolower($row['Name']) ?>
  <li>
    <a href="name.php?<?= http_build_query(['name'=>$word]) ?>"><?= e($word)?></a>
  </li>
  <?php endforeach; ?>
</ol>
</div>