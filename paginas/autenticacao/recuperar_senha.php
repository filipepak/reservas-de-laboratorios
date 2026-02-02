<?php

?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Recuperar senha</title>
</head>
<body>

<h2>Recuperar senha</h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('autenticacao/recuperar_senha_post') ?>">
  <label>Digite seu e-mail</label><br>
  <input type="email" name="email" required><br><br>
  <button type="submit">Gerar link</button>
</form>

<p><a href="<?= url('autenticacao/entrar') ?>">Voltar ao login</a></p>

</body>
</html>
