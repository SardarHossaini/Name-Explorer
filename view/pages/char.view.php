<div class="index-view">
  <h1 class="char-title">Names Start with: <?= $letter ?></h1>
<ul class="names">
  <?php foreach($test as $row): ?>
    <?php $word=strtolower($row['Name']) ?>
    <li>
       <a href="name.php?<?php echo http_build_query(['name'=>$word])?>"><?= e($word)?></a>
    </li>
  <?php endforeach; ?>
</ul>
<?php 
$totalPage=$pagination['count']/$pagination['prePage']+1;
var_dump($pagination['count']);
var_dump($pagination['prePage']);
var_dump($totalPage);
?>
<div class="page">
  <?php 
for($x=1;$x<=($pagination['count']/$pagination['prePage']+1);$x++): ?>
  <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$x])?>" class="pages"><?= $x ?></a>
<?php endfor; ?>
</div>
</div>

