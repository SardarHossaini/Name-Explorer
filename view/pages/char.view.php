<ul class="names">
  <?php foreach($test as $row): ?>
    <?php $word=strtolower($row['Name']) ?>
    <li>
       <a href="name.php?<?php echo http_build_query(['name'=>$word])?>"><?= e($word)?></a>
    </li>
  <?php endforeach; ?>
</ul>