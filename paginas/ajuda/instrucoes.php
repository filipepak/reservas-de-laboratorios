<?php

so_admin();

// Exemplo de uso do carregador:
carregar("app/config/conexao.php");
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Instruções</title>
</head>
<body>
  <h2>Instruções</h2>
  <p>Se você está vendo isso, o roteamento está funcionando ✅</p>

  <p><a href="<?= url('autenticacao/entrar') ?>">Ir para Login</a></p>
</body>
</html>
