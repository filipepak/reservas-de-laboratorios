<?php
if (usuario_logado()) {
  header("Location: " . url("painel/index"));
  exit;
}
?>


<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Entrar</title>
</head>
<body>

<h2>Entrar no Sistema</h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('autenticacao/entrar_post') ?>">
  <label>E-mail</label><br>
  <input type="email" name="email" required><br><br>

  <label>Senha</label><br>
  <input type="password" name="senha" required><br><br>

  <button type="submit">Entrar</button>
</form>

<p>
  <a href="<?= url('autenticacao/cadastrar_professor') ?>">Criar conta (Professor)</a> |
  <a href="<?= url('autenticacao/recuperar_senha') ?>">Esqueci minha senha</a>
  <a href="index.php?r=publico/horarios">Ver horários dos laboratórios (público)</a>

</p>

</body>
</html>
