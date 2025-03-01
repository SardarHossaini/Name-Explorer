<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>baby common names</title>
  <link rel="stylesheet" href="style/style.css">
  <link rel="stylesheet" href="style/custom.css">
  <link rel="stylesheet" href="style/output.css">
</head>
<body>
  <header>
    <h1 class="title font-bold text-5xl text-red-700"><a href="index.php">Name Explorer</a></h1>
    <p>Explore and find names</p>
    <nav>
      <?php $letter=strtoupper($letter); ?>
      <?php foreach($alphabet as $char): ?>
        <a href="char.php?letter=<?=e($char)?>"
        <?php if(!empty($letter) && $letter==$char):?> 
        class="active"
        <?php endif; ?>
        ><?=e($char)?></a>
      <?php endforeach; ?>
    </nav>
  </header>
  <main>
    <?php echo $contents ; ?>
  </main>
</body>
</html>