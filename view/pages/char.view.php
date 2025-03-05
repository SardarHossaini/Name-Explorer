<div class="index-view">
  <h1 class="char-title">Names Start with: <?= $letter ?></h1>
<ul>
  <?php foreach($test as $row): ?>
    <?php $word=strtolower($row['Name']) ?>
    <li>
       <a href="name.php?<?php echo http_build_query(['name'=>$word])?>"><?= e($word)?></a>
    </li>
  <?php endforeach; ?>
</ul>
<?php 
$totalPage=(int) ($pagination['count']/$pagination['prePage'])+1;
$helfTotal=$totalPage/2;
?>
<div class="pagination">
  <?php if($totalPage <= 9):?>
    <?php for($x=1;$x<=($totalPage);$x++): ?>
      <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$x])?>" class=<?= $pagination['page']==$x?"active":""; ?>><?= $x ?></a>
    <?php endfor; ?>
  
  <?php elseif($totalPage>9):?>
    <?php if($pagination['page']>1): ?>
      <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$pagination['page']-1]) ?>">Prev</a>
    <?php endif; ?>
    <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>1]) ?>" class=<?= $pagination['page']===1 ? "active":""; ?>>1</a>
    <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>2]) ?>" class=<?= $pagination['page']===2 ? "active":""; ?>>2</a>
    <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>3]) ?>" class="<?= $pagination['page']===3 ? "active":""; ?>">3</a>
    <?php if($pagination['page']<$helfTotal && $pagination['page']>3): ?>
      <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']]) ?>" class="active"><?= $pagination['page'] ?></a>
  <?php endif ?>
    <span>....</span>
    <?php if($pagination['page']>=$helfTotal): ?>
    <a href="index.php?<?php echo http_build_query(['page'=>$pagination['page']]) ?>" class="active"><?= $pagination['page'] ?></a>
  <?php endif ?>
    <?php if($pagination['page']<=$totalPage-1 && $pagination['page'] !=$totalPage-1): ?>
      <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$totalPage-1]) ?>"><?= $totalPage-1 ?></a>
    <?php endif; ?>
    <?php if($pagination['page']!== $totalPage):?>
      <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$totalPage]) ?>"><?= $totalPage ?></a>
    <?php endif; ?>
    <?php if($pagination['page']<$totalPage):?>
      <a href="char.php?<?php echo http_build_query(['letter'=>$letter,'page'=>$pagination['page']+1]) ?>">Next</a>
    <?php endif ?>
  <?php endif; ?>

</div>
</div>

