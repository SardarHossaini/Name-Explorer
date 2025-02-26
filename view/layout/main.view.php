<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>baby common names</title>
  <link rel="stylesheet" href="style/style.css">
  <link rel="stylesheet" href="style/custom.css">
</head>
<body>
  <header>
    <h1 class="title"><a href="index.php">Name Explorer</a></h1>
    <p>Explore and find names</p>
    <nav>
      <?php foreach($alphabet as $letter): ?>
        <a href="char.php?letter=<?=e($letter)?>" class="active"><?=e($letter)?></a>
      <?php endforeach; ?>
    </nav>
  </header>
  <main>
    <?php echo $contents ; ?>
  </main>
</body>
</html>