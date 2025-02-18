<?php

require __DIR__."/inc/all.inc.php";
$name=(string) ($_GET['name']??'');
if(empty($name)){
  header('Location:index.php');
  die();
}

$name_list=get_name_entries($name);

?>

<?php require __DIR__."/view/header.php"; ?>

<div class="names">
  <h1>Statistic for the name: <?= e($name)?></h1>
<?php if(empty($name_list)):?>
  <p>We couldn't find this name!!!</p>
<?php else:?>
  <table>
    <thead>
      <tr>
        <td>Year</td>
        <td>Number of Babies born</td>
      </tr>
    </thead>
    <tbody>
      <?php foreach($name_list AS $name): ?>
        <tr>
          <td><?=e($name['Years'])?></td>
          <td><?=e($name['Count'])?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>


<?php require __DIR__."/view/footer.php"; ?>