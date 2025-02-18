<?php
$alphabet= gen_alphabet();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>baby common names</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>
  <header>
    <h1>Name Explorer</h1>
    <p>Explore and find names</p>
    <nav>
      <?php foreach($alphabet as $letter): ?>
        <a href="index.php?letter=<?=e($letter)?>"><?=e($letter)?></a>
      <?php endforeach; ?>
    </nav>
  </header>
  <main>