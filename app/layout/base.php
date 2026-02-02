<?php
$cssExtras = $cssExtras ?? [];
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titulo ?? 'Reservas Lab') ?></title>

  <!-- CSS GLOBAL -->
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

  <!-- CSS opcional por página -->
  <?php foreach ($cssExtras as $css): ?>
    <link rel="stylesheet" href="<?= asset('css/' . $css) ?>">
  <?php endforeach; ?>
</head>
<body>

<?= $conteudo ?? '' ?>

</body>
</html>
