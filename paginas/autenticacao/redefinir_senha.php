<?php
so_admin();
$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Redefinir senha</title>
</head>
<body>

<h2>Redefinir senha</h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('autenticacao/redefinir_senha_post') ?>">
  <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
  <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

  <label>Nova senha</label><br>
  <input name="senha" type="password" minlength="6" required><br><br>

  <label>Confirmar senha</label><br>
  <input name="senha2" type="password" minlength="6" required><br><br>

  <button type="submit">Alterar senha</button>
</form>

<p><a href="<?= url('autenticacao/entrar') ?>">Voltar ao login</a></p>

</body>
</html>
