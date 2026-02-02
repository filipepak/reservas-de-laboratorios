<?php

if (!empty($_SESSION['usuario_id'])) {
  header("Location: " . url("painel"));
  exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Cadastrar Professor</title>
</head>
<body>

<h2>Cadastro de Professor</h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('autenticacao/cadastrar_professor_post') ?>">
  <label>Nome</label><br>
  <input name="nome" required><br><br>

  <label>E-mail</label><br>
  <input name="email" type="email" required><br><br>

  <label>SIAPE (opcional)</label><br>
  <input name="siape" placeholder="Somente números/letras"><br><br>

  <label>Senha</label><br>
  <input name="senha" type="password" minlength="6" required><br><br>

  <label>Confirmar senha</label><br>
  <input name="senha2" type="password" minlength="6" required><br><br>

  <button type="submit">Cadastrar</button>
</form>

<p><a href="<?= url('autenticacao/entrar') ?>">Voltar ao login</a></p>

</body>
</html>
